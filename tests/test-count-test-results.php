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

	/**
	 * Tests that the rendered results table counts errored runs in the Failed column.
	 */
	public function test_result_set_all_template_counts_errored_runs_in_failed_column() {
		$mixed_revision_id = self::factory()->post->create(
			array(
				'post_type'  => 'result',
				'post_title' => 'r64677',
				'post_name'  => 'r64677',
			)
		);

		$passed_id = self::factory()->post->create(
			array(
				'post_type'   => 'result',
				'post_parent' => $mixed_revision_id,
			)
		);
		wp_set_object_terms( $passed_id, 'Passed', 'report-result' );

		$failed_id = self::factory()->post->create(
			array(
				'post_type'   => 'result',
				'post_parent' => $mixed_revision_id,
			)
		);
		wp_set_object_terms( $failed_id, 'Failed', 'report-result' );

		$errored_id = self::factory()->post->create(
			array(
				'post_type'   => 'result',
				'post_parent' => $mixed_revision_id,
			)
		);
		wp_set_object_terms( $errored_id, 'Errored', 'report-result' );

		$errors_only_revision_id = self::factory()->post->create(
			array(
				'post_type'  => 'result',
				'post_title' => 'r64678',
				'post_name'  => 'r64678',
			)
		);

		$only_errored_id = self::factory()->post->create(
			array(
				'post_type'   => 'result',
				'post_parent' => $errors_only_revision_id,
			)
		);
		wp_set_object_terms( $only_errored_id, 'Errored', 'report-result' );

		$revisions = array(
			get_post( $mixed_revision_id ),
			get_post( $errors_only_revision_id ),
		);

		ob_start();
		require dirname( __DIR__ ) . '/parts/result-set-all.php';
		$html = ob_get_clean();

		preg_match_all(
			'/ptr-status-badge-(passed|failed)">\s*(\d+)\s*</',
			$html,
			$matches,
			PREG_SET_ORDER
		);

		$badges = array_map(
			static function ( $badge_match ) {
				return $badge_match[1] . ':' . $badge_match[2];
			},
			$matches
		);

		$this->assertSame(
			array( 'passed:1', 'failed:2', 'passed:0', 'failed:1' ),
			$badges,
			'Rendered results table should include errored runs in the Failed column for both mixed and errors-only revisions.'
		);
	}
}
