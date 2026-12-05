<?php

namespace Tests\Unit;

use App\Services\LiteracyScoringService;
use PHPUnit\Framework\TestCase;

class LiteracyScoringServiceTest extends TestCase
{
    public function test_public_questions_do_not_leak_answer_keys(): void
    {
        $service = new LiteracyScoringService;
        foreach (['PRE_TEST', 'POST_TEST'] as $stage) {
            $questions = $service->publicQuestions($stage);
            $this->assertCount(5, $questions);
            foreach ($questions as $q) {
                $this->assertArrayNotHasKey('correct', $q);
                $this->assertArrayNotHasKey('fomo_trap', $q);
            }
        }
    }

    public function test_pre_and_post_test_use_distinct_scenarios_and_grade_accurately(): void
    {
        $service = new LiteracyScoringService;

        $prePrompts = array_column($service->publicQuestions('PRE_TEST'), 'prompt');
        $postPrompts = array_column($service->publicQuestions('POST_TEST'), 'prompt');
        $this->assertEmpty(array_intersect($prePrompts, $postPrompts));

        $perfectPre = $service->evaluate([
            'q1' => 'a',
            'q2' => 'b',
            'q3' => 'c',
            'q4' => 'a',
            'q5' => 'b',
        ], 'PRE_TEST');

        $this->assertSame(5, $perfectPre['score_correct']);
        $this->assertSame(0, $perfectPre['fomo_bias_score']);
        $this->assertSame(100, $perfectPre['compounding_logic_score']);

        $perfectPost = $service->evaluate([
            'q1' => 'b',
            'q2' => 'c',
            'q3' => 'b',
            'q4' => 'd',
            'q5' => 'b',
        ], 'POST_TEST');

        $this->assertSame(5, $perfectPost['score_correct']);
        $this->assertSame(0, $perfectPost['fomo_bias_score']);

        $fomoHeavy = $service->evaluate([
            'q1' => 'c',
            'q2' => 'a',
            'q3' => 'b',
            'q4' => 'b',
            'q5' => 'a',
        ], 'PRE_TEST');

        $this->assertSame(0, $fomoHeavy['score_correct']);
        $this->assertSame(100, $fomoHeavy['fomo_bias_score']);
        $this->assertSame(0, $fomoHeavy['compounding_logic_score']);
    }
}
