<?php

namespace Tests\Unit;

use App\Services\LiteracyScoringService;
use PHPUnit\Framework\TestCase;

class LiteracyScoringServiceTest extends TestCase
{
    public function test_public_questions_do_not_leak_answer_keys(): void
    {
        $service = new LiteracyScoringService;
        $questions = $service->publicQuestions();

        $this->assertCount(5, $questions);
        foreach ($questions as $q) {
            $this->assertArrayNotHasKey('correct', $q);
            $this->assertArrayNotHasKey('fomo_trap', $q);
        }
    }

    public function test_server_side_grading_evaluates_perfect_and_fomo_scores(): void
    {
        $service = new LiteracyScoringService;

        $perfect = $service->evaluate([
            'q1' => 'a',
            'q2' => 'b',
            'q3' => 'c',
            'q4' => 'a',
            'q5' => 'b',
        ]);

        $this->assertSame(5, $perfect['score_correct']);
        $this->assertSame(0, $perfect['fomo_bias_score']);
        $this->assertSame(100, $perfect['compounding_logic_score']);

        $fomoHeavy = $service->evaluate([
            'q1' => 'c',
            'q2' => 'a',
            'q3' => 'b',
            'q4' => 'b',
            'q5' => 'a',
        ]);

        $this->assertSame(0, $fomoHeavy['score_correct']);
        $this->assertSame(100, $fomoHeavy['fomo_bias_score']);
        $this->assertSame(0, $fomoHeavy['compounding_logic_score']);
    }
}
