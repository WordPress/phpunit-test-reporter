<?php
/**
 * Class TestCountTestResults
 *
 * @package PHPUnit_Test_Reporter
 */

/**
 * Tests for `ptr_count_test_results()`.
 */
class TestCountTestResults extends WP_UnitTestCase {

	/**
	 * Tests counting passed, failed, errored, and combined failed/errored test results.
	 */
	public function test_count_test_results_includes_errored_with_failed() {
		$revision_id = self::factory()->post->create(
			array(
				'post_type'  => 'result',
				'post_title' => 'r64675',
				'post_name'  => 'r64675',
			)
		);

		$passed_id = self::factory()->post->create(
			array(
				'post_type'   => 'result',
				'post_parent' => $revision_id,
			)
		);
		wp_set_object_terms( $passed_id, 'Passed', 'report-result' );

		$failed_id = self::factory()->post->create(
			array(
				'post_type'   => 'result',
				'post_parent' => $revision_id,
			)
		);
		wp_set_object_terms( $failed_id, 'Failed', 'report-result' );

		$errored_id = self::factory()->post->create(
			array(
				'post_type'   => 'result',
				'post_parent' => $revision_id,
			)
		);
		wp_set_object_terms( $errored_id, 'Errored', 'report-result' );

		$this->assertSame( 1, ptr_count_test_results( $revision_id ), 'Default status should count only passed runs.' );
		$this->assertSame( 1, ptr_count_test_results( $revision_id, 'failed' ), 'Single failed slug should count only failed runs.' );
		$this->assertSame( 1, ptr_count_test_results( $revision_id, 'errored' ), 'Single errored slug should count only errored runs.' );
		$this->assertSame( 2, ptr_count_test_results( $revision_id, array( 'failed', 'errored' ) ), 'Passing both failed and errored slugs should count both.' );
	}

	/**
	 * Tests that `ptr_count_test_results()` returns 0 when no matching results exist.
	 */
	public function test_count_test_results_returns_zero_when_empty() {
		$revision_id = self::factory()->post->create(
			array(
				'post_type'  => 'result',
				'post_title' => 'r64676',
				'post_name'  => 'r64676',
			)
		);

		$this->assertSame( 0, ptr_count_test_results( $revision_id, array( 'failed', 'errored' ) ) );
	}
}
