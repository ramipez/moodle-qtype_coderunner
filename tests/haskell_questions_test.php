<?php
// This file is part of CodeRunner - http://coderunner.org.nz/
//
// CodeRunner is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// CodeRunner is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with CodeRunner.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Unit tests for Haskell (GHC) and Hugs 98 questions.
 * @group qtype_coderunner
 *
 * @package    qtype
 * @subpackage coderunner
 * @copyright  2024 CodeRunner Contributors
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_coderunner;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/type/coderunner/tests/test.php');

/**
 * @coversNothing
 */
class haskell_questions_test extends \qtype_coderunner_testcase {

    // ── GHC Haskell ──────────────────────────────────────────────────────────

    protected function setUp(): void {
        parent::setUp();
    }

    public function test_haskell_function_correct(): void {
        $this->check_language_available('haskell');
        $q = $this->make_question('haskell_double');
        $response = ['answer' => "double :: Int -> Int\ndouble n = n * 2"];
        [$mark, $grade, $cache] = $q->grade_response($response);
        $this->assertEquals(1, $mark);
        $this->assertEquals(\question_state::$gradedright, $grade);
        $testoutcome = unserialize($cache['_testoutcome']);
        $this->assertTrue($testoutcome->all_correct());
    }

    public function test_haskell_function_wrong_answer(): void {
        $this->check_language_available('haskell');
        $q = $this->make_question('haskell_double');
        $response = ['answer' => "double :: Int -> Int\ndouble n = n + 1"];
        [$mark, $grade, ] = $q->grade_response($response);
        $this->assertEquals(0, $mark);
        $this->assertEquals(\question_state::$gradedwrong, $grade);
    }

    public function test_haskell_function_compile_error(): void {
        $this->check_language_available('haskell');
        $q = $this->make_question('haskell_double');
        $response = ['answer' => "double :: Int -> Int\ndouble n = n * "];
        [$mark, $grade, $cache] = $q->grade_response($response);
        $this->assertEquals(0, $mark);
        $this->assertEquals(\question_state::$gradedwrong, $grade);
        $testoutcome = unserialize($cache['_testoutcome']);
        $this->assertTrue($testoutcome->has_syntax_error());
    }

    public function test_haskell_program_hello_world(): void {
        $this->check_language_available('haskell');
        $q = $this->make_question('haskell_hello');
        $response = ['answer' => "main :: IO ()\nmain = putStrLn \"Hello, Haskell!\""];
        [$mark, $grade, ] = $q->grade_response($response);
        $this->assertEquals(1, $mark);
        $this->assertEquals(\question_state::$gradedright, $grade);
    }

    // ── Hugs 98 ──────────────────────────────────────────────────────────────

    public function test_hugs_function_correct(): void {
        $this->check_language_available('hugs');
        $q = $this->make_question('hugs_double');
        $response = ['answer' => "double :: Int -> Int\ndouble n = n * 2"];
        [$mark, $grade, $cache] = $q->grade_response($response);
        $this->assertEquals(1, $mark);
        $this->assertEquals(\question_state::$gradedright, $grade);
        $testoutcome = unserialize($cache['_testoutcome']);
        $this->assertTrue($testoutcome->all_correct());
    }

    public function test_hugs_function_wrong_answer(): void {
        $this->check_language_available('hugs');
        $q = $this->make_question('hugs_double');
        $response = ['answer' => "double :: Int -> Int\ndouble n = n + 1"];
        [$mark, $grade, ] = $q->grade_response($response);
        $this->assertEquals(0, $mark);
        $this->assertEquals(\question_state::$gradedwrong, $grade);
    }

    public function test_hugs_program_hello_world(): void {
        $this->check_language_available('hugs');
        $q = $this->make_question('hugs_hello');
        $response = ['answer' => "main :: IO ()\nmain = putStrLn \"Hello, Hugs!\""];
        [$mark, $grade, ] = $q->grade_response($response);
        $this->assertEquals(1, $mark);
        $this->assertEquals(\question_state::$gradedright, $grade);
    }
}
