<?php

namespace Larashield\Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Larashield\Tests\TestCase;

/**
 * The users migration is guarded: an application that already owns a users
 * table (every Laravel app does) must keep it, gain only the columns this
 * package needs, and never lose data. These tests run the migration directly,
 * against a table the test itself created, so they exercise both branches.
 */
class UsersMigrationGuardTest extends TestCase
{
    /** Package migrations are deliberately not run here. */
    protected function defineDatabaseMigrations(): void
    {
    }

    protected function migration()
    {
        return require __DIR__ . '/../../src/database/migrations/2025_09_01_000000_create_users_table.php';
    }

    public function test_it_creates_the_users_table_when_the_application_has_none(): void
    {
        $this->assertFalse(Schema::hasTable('users'));

        $this->migration()->up();

        $this->assertTrue(Schema::hasTable('users'));
        foreach (['name', 'email', 'password', 'phone', 'gender', 'user_type', 'status'] as $column) {
            $this->assertTrue(Schema::hasColumn('users', $column));
        }
    }

    public function test_it_adds_only_missing_columns_to_an_existing_users_table(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('locale')->nullable();
            $table->string('password');
            $table->timestamps();
        });

        $this->migration()->up();

        foreach (['phone', 'gender', 'user_type', 'status'] as $column) {
            $this->assertTrue(
                Schema::hasColumn('users', $column),
                "Expected the migration to add the [{$column}] column."
            );
        }

        // Columns the application owns are untouched.
        $this->assertTrue(Schema::hasColumn('users', 'locale'));
        $this->assertTrue(Schema::hasColumn('users', 'password'));
    }

    public function test_it_is_idempotent_on_a_table_it_already_extended(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password');
        });

        $this->migration()->up();
        $this->migration()->up();

        $this->assertTrue(Schema::hasColumn('users', 'phone'));
        $this->assertTrue(Schema::hasColumn('users', 'status'));
    }

    public function test_down_never_drops_an_application_users_table(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password');
        });

        $this->migration()->down();

        $this->assertTrue(Schema::hasTable('users'));
        $this->assertTrue(Schema::hasColumn('users', 'password'));
    }
}
