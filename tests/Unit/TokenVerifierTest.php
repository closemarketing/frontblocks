<?php
/**
 * Tests for FrontBlocks\GoogleSignIn\TokenVerifier.
 *
 * TokenVerifier hand-verifies Google-issued ID tokens (RS256 against
 * Google's JWKS) with no external library, so these tests build real
 * RS256-signed JWTs against a locally generated key pair and short-circuit
 * the JWKS HTTP fetch (via pre_http_request) to serve that key pair's
 * public half, instead of calling out to Google.
 *
 * @package FrontBlocks
 */

use FrontBlocks\GoogleSignIn\TokenVerifier;
use Yoast\WPTestUtils\WPIntegration\TestCase;

class TokenVerifierTest extends TestCase {

	const CLIENT_ID = 'test-client-id.apps.googleusercontent.com';
	const KEY_ID     = 'test-key-1';

	/**
	 * RSA key pair used to sign tokens in these tests.
	 *
	 * @var resource|\OpenSSLAsymmetricKey
	 */
	private $private_key;

	/**
	 * PEM-encoded public key matching $private_key.
	 *
	 * @var string
	 */
	private $public_key_pem;

	public function setUp(): void {
		parent::setUp();

		delete_transient( 'frbl_google_jwks' );

		$key_pair = openssl_pkey_new(
			array(
				'private_key_bits' => 2048,
				'private_key_type' => OPENSSL_KEYTYPE_RSA,
			)
		);

		$this->private_key = $key_pair;
		$details            = openssl_pkey_get_details( $key_pair );
		$this->public_key_pem = $details['key'];

		// Serve this key pair's public half as Google's JWKS whenever
		// TokenVerifier fetches it, instead of calling the real endpoint.
		add_filter( 'pre_http_request', array( $this, 'mock_jwks_response' ), 10, 3 );
	}

	public function tearDown(): void {
		remove_filter( 'pre_http_request', array( $this, 'mock_jwks_response' ) );
		delete_transient( 'frbl_google_jwks' );

		parent::tearDown();
	}

	/**
	 * Short-circuit wp_remote_get() for Google's JWKS endpoint with a JWKS
	 * document built from this test's own key pair.
	 *
	 * @param false|array $preempt Whether to preempt the request.
	 * @param array       $args    Request args.
	 * @param string      $url     Request URL.
	 * @return false|array
	 */
	public function mock_jwks_response( $preempt, $args, $url ) {
		if ( TokenVerifier::JWKS_URI !== $url ) {
			return $preempt;
		}

		$details = openssl_pkey_get_details( $this->private_key );
		$rsa     = $details['rsa'];

		$jwk = array(
			'kty' => 'RSA',
			'kid' => self::KEY_ID,
			'alg' => 'RS256',
			'use' => 'sig',
			'n'   => $this->base64url_encode( $rsa['n'] ),
			'e'   => $this->base64url_encode( $rsa['e'] ),
		);

		return array(
			'response' => array( 'code' => 200 ),
			'body'     => wp_json_encode( array( 'keys' => array( $jwk ) ) ),
		);
	}

	/**
	 * Build a real RS256-signed JWT from header/payload overrides.
	 *
	 * @param array $payload_overrides Payload claims to override/add.
	 * @param array $header_overrides  Header fields to override/add.
	 * @param mixed $signing_key       Private key to sign with (defaults to this test's key pair).
	 * @return string
	 */
	private function build_token( array $payload_overrides = array(), array $header_overrides = array(), $signing_key = null ) {
		$header = array_merge(
			array(
				'alg' => 'RS256',
				'kid' => self::KEY_ID,
				'typ' => 'JWT',
			),
			$header_overrides
		);

		$payload = array_merge(
			array(
				'iss'            => 'https://accounts.google.com',
				'aud'            => self::CLIENT_ID,
				'sub'            => '1234567890',
				'email'          => 'user@example.com',
				'email_verified' => true,
				'exp'            => time() + HOUR_IN_SECONDS,
			),
			$payload_overrides
		);

		$header_b64  = $this->base64url_encode( wp_json_encode( $header ) );
		$payload_b64 = $this->base64url_encode( wp_json_encode( $payload ) );

		$signing_input = $header_b64 . '.' . $payload_b64;

		openssl_sign( $signing_input, $signature, $signing_key ?? $this->private_key, OPENSSL_ALGO_SHA256 );

		return $signing_input . '.' . $this->base64url_encode( $signature );
	}

	private function base64url_encode( $data ) {
		return rtrim( strtr( base64_encode( $data ), '+/', '-_' ), '=' );
	}

	public function test_missing_token_is_rejected() {
		$result = TokenVerifier::verify( '', self::CLIENT_ID );

		$this->assertWPError( $result );
		$this->assertSame( 'frbl_gsi_missing_token', $result->get_error_code() );
	}

	public function test_malformed_token_without_three_parts_is_rejected() {
		$result = TokenVerifier::verify( 'not-a-jwt', self::CLIENT_ID );

		$this->assertWPError( $result );
		$this->assertSame( 'frbl_gsi_malformed_token', $result->get_error_code() );
	}

	public function test_malformed_token_with_non_json_parts_is_rejected() {
		$result = TokenVerifier::verify( 'aaa.bbb.ccc', self::CLIENT_ID );

		$this->assertWPError( $result );
		$this->assertSame( 'frbl_gsi_malformed_token', $result->get_error_code() );
	}

	public function test_unsupported_algorithm_is_rejected() {
		$token  = $this->build_token( array(), array( 'alg' => 'HS256' ) );
		$result = TokenVerifier::verify( $token, self::CLIENT_ID );

		$this->assertWPError( $result );
		$this->assertSame( 'frbl_gsi_unsupported_alg', $result->get_error_code() );
	}

	public function test_unknown_key_id_is_rejected() {
		$token  = $this->build_token( array(), array( 'kid' => 'some-other-key' ) );
		$result = TokenVerifier::verify( $token, self::CLIENT_ID );

		$this->assertWPError( $result );
		$this->assertSame( 'frbl_gsi_unknown_key', $result->get_error_code() );
	}

	public function test_invalid_signature_is_rejected() {
		// Sign with a different key pair than the one served in the JWKS mock.
		$other_key_pair = openssl_pkey_new(
			array(
				'private_key_bits' => 2048,
				'private_key_type' => OPENSSL_KEYTYPE_RSA,
			)
		);

		$token  = $this->build_token( array(), array(), $other_key_pair );
		$result = TokenVerifier::verify( $token, self::CLIENT_ID );

		$this->assertWPError( $result );
		$this->assertSame( 'frbl_gsi_bad_signature', $result->get_error_code() );
	}

	public function test_wrong_issuer_is_rejected() {
		$token  = $this->build_token( array( 'iss' => 'https://evil.example.com' ) );
		$result = TokenVerifier::verify( $token, self::CLIENT_ID );

		$this->assertWPError( $result );
		$this->assertSame( 'frbl_gsi_bad_issuer', $result->get_error_code() );
	}

	public function test_accounts_google_com_without_scheme_is_a_valid_issuer() {
		$token  = $this->build_token( array( 'iss' => 'accounts.google.com' ) );
		$result = TokenVerifier::verify( $token, self::CLIENT_ID );

		$this->assertIsArray( $result );
	}

	public function test_wrong_audience_is_rejected() {
		$token  = $this->build_token( array( 'aud' => 'someone-elses-client-id' ) );
		$result = TokenVerifier::verify( $token, self::CLIENT_ID );

		$this->assertWPError( $result );
		$this->assertSame( 'frbl_gsi_bad_audience', $result->get_error_code() );
	}

	public function test_expired_token_is_rejected() {
		$token  = $this->build_token( array( 'exp' => time() - 10 ) );
		$result = TokenVerifier::verify( $token, self::CLIENT_ID );

		$this->assertWPError( $result );
		$this->assertSame( 'frbl_gsi_expired', $result->get_error_code() );
	}

	public function test_unverified_email_is_rejected() {
		$token  = $this->build_token( array( 'email_verified' => false ) );
		$result = TokenVerifier::verify( $token, self::CLIENT_ID );

		$this->assertWPError( $result );
		$this->assertSame( 'frbl_gsi_email_unverified', $result->get_error_code() );
	}

	public function test_missing_email_is_rejected() {
		$token  = $this->build_token( array( 'email' => '' ) );
		$result = TokenVerifier::verify( $token, self::CLIENT_ID );

		$this->assertWPError( $result );
		$this->assertSame( 'frbl_gsi_incomplete_payload', $result->get_error_code() );
	}

	public function test_missing_sub_is_rejected() {
		$token  = $this->build_token( array( 'sub' => '' ) );
		$result = TokenVerifier::verify( $token, self::CLIENT_ID );

		$this->assertWPError( $result );
		$this->assertSame( 'frbl_gsi_incomplete_payload', $result->get_error_code() );
	}

	public function test_valid_token_returns_decoded_payload() {
		$token  = $this->build_token( array( 'email' => 'jane@example.com', 'sub' => 'abc123' ) );
		$result = TokenVerifier::verify( $token, self::CLIENT_ID );

		$this->assertIsArray( $result );
		$this->assertSame( 'jane@example.com', $result['email'] );
		$this->assertSame( 'abc123', $result['sub'] );
	}

	public function test_jwks_is_cached_in_a_transient_after_first_fetch() {
		$token = $this->build_token();

		$this->assertFalse( get_transient( 'frbl_google_jwks' ) );
		TokenVerifier::verify( $token, self::CLIENT_ID );
		$this->assertIsArray( get_transient( 'frbl_google_jwks' ) );
	}
}
