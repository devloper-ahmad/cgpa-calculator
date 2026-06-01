<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('subjects', 'title')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->string('title')->nullable()->after('code');
            });
        }

        if (! Schema::hasColumn('semesters', 'semester_gpa')) {
            Schema::table('semesters', function (Blueprint $table) {
                $table->decimal('semester_gpa', 8, 4)->nullable()->after('name');
            });
        }

        if (! $this->indexExists('semesters', 'semesters_student_id_name_unique')) {
            Schema::table('semesters', function (Blueprint $table) {
                $table->unique(['student_id', 'name']);
            });
        }

        if (! Schema::hasColumn('results', 'student_id')) {
            Schema::drop('results');

            Schema::create('results', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained()->cascadeOnDelete();
                $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
                $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
                $table->string('teacher_name')->nullable();
                $table->decimal('mid_marks', 8, 2)->nullable();
                $table->decimal('sessional_marks', 8, 2)->nullable();
                $table->decimal('practical_marks', 8, 2)->nullable();
                $table->decimal('final_marks', 8, 2)->nullable();
                $table->unsignedSmallInteger('marks');
                $table->string('grade', 4)->nullable();
                $table->decimal('grade_points', 8, 2);
                $table->timestamps();
                $table->unique(['student_id', 'semester_id', 'subject_id']);
            });

            return;
        }

        Schema::table('results', function (Blueprint $table) {
            if (! Schema::hasColumn('results', 'teacher_name')) {
                $table->string('teacher_name')->nullable()->after('subject_id');
            }
            if (! Schema::hasColumn('results', 'mid_marks')) {
                $table->decimal('mid_marks', 8, 2)->nullable()->after('teacher_name');
            }
            if (! Schema::hasColumn('results', 'sessional_marks')) {
                $table->decimal('sessional_marks', 8, 2)->nullable()->after('mid_marks');
            }
            if (! Schema::hasColumn('results', 'practical_marks')) {
                $table->decimal('practical_marks', 8, 2)->nullable()->after('sessional_marks');
            }
            if (! Schema::hasColumn('results', 'final_marks')) {
                $table->decimal('final_marks', 8, 2)->nullable()->after('practical_marks');
            }
            if (! Schema::hasColumn('results', 'grade')) {
                $table->string('grade', 4)->nullable()->after('marks');
            }
        });

        if (! $this->indexExists('results', 'results_student_id_semester_id_subject_id_unique')) {
            Schema::table('results', function (Blueprint $table) {
                $table->unique(['student_id', 'semester_id', 'subject_id']);
            });
        }
    }

    public function down(): void
    {
        // Intentionally minimal — repair migration for existing DBs.
    }

    private function indexExists(string $table, string $indexName): bool
    {
        $rows = DB::select('SHOW INDEX FROM `'.$table.'` WHERE Key_name = ?', [$indexName]);

        return count($rows) > 0;
    }
};
