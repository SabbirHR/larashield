<?php

namespace Larashield\Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Larashield\Tests\TestCase;

class MigrationTest extends TestCase
{
    public function test_users_table_is_created_with_package_columns(): void
    {
        $this->assertTrue(Schema::hasTable('users'));

        foreach (['phone', 'gender', 'user_type', 'status'] as $column) {
            $this->assertTrue(
                Schema::hasColumn('users', $column),
                "Expected users table to have a [{$column}] column."
            );
        }
    }

    public function test_permission_tables_are_created(): void
    {
        foreach (['roles', 'permissions', 'model_has_roles', 'model_has_permissions'] as $table) {
            $this->assertTrue(
                Schema::hasTable($table),
                "Expected [{$table}] to exist."
            );
        }
    }

    public function test_permission_group_tables_are_created(): void
    {
        $this->assertTrue(Schema::hasTable('permission_groups'));
        $this->assertTrue(Schema::hasTable('permission_permission_group'));

        foreach (['id', 'name', 'created_at'] as $column) {
            $this->assertTrue(Schema::hasColumn('permission_groups', $column));
        }
    }

    public function test_support_tables_are_created(): void
    {
        $this->assertTrue(Schema::hasTable('personal_access_tokens'));
        $this->assertTrue(Schema::hasTable('audits'));
    }
}
