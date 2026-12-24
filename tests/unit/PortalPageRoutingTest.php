<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class PortalPageRoutingTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
        $forge = \Config\Database::forge('tests');
        $forge->dropTable('settings', true);
        $forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'auto_increment' => true],
            'class' => ['type' => 'VARCHAR', 'constraint' => 255],
            'key' => ['type' => 'VARCHAR', 'constraint' => 255],
            'value' => ['type' => 'TEXT', 'null' => true],
            'type' => ['type' => 'VARCHAR', 'constraint' => 31],
            'context' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $forge->addKey('id', true);
        $forge->createTable('settings');
        $forge->dropTable('auth_remember_tokens', true);
        $forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'auto_increment' => true],
            'user_id' => ['type' => 'INT', 'constraint' => 10],
            'selector' => ['type' => 'VARCHAR', 'constraint' => 255],
            'hashedValidator' => ['type' => 'VARCHAR', 'constraint' => 255],
            'expires' => ['type' => 'DATETIME'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $forge->addKey('id', true);
        $forge->createTable('auth_remember_tokens');
        auth()->logout();
    }

    protected function tearDown(): void
    {
        auth()->logout();
        $forge = \Config\Database::forge('tests');
        $forge->dropTable('auth_remember_tokens', true);
        $forge->dropTable('settings', true);
        parent::tearDown();
    }

    public function testShieldLoginAcceptsPortalUsernames(): void
    {
        $this->assertSame(['username'], config('Auth')->validFields);
        $this->assertSame('portal_auth', config('Auth')->sessionConfig['field']);
        $this->assertTrue(config('Auth')->sessionConfig['allowRemembering']);
        $this->assertFalse(config('Auth')->allowRegistration);
        $this->assertFalse(config('Auth')->allowMagicLinkLogins);
    }

    public function testLegacyRoleSessionDoesNotRenderAdminNavigation(): void
    {
        $this->withSession([
            'role' => 'admin',
            'user_id' => 1,
            'display_name' => 'Admin',
            'user' => ['id' => 1],
        ]);

        $response = $this->get('/');
        $response->assertOK();
        $response->assertDontSee('Instructors Attendance');
    }

    public function testPublicHomeAndRoleLoginPagesRenderFromOrganizedViews(): void
    {
        foreach ([
            '/' => 'Welcome to CampusPulse',
            '/student' => 'Student sign in',
            '/instructor' => 'Instructor sign in',
            '/myadmin/' => 'Administrator sign in',
        ] as $path => $heading) {
            $response = $this->get($path);
            $response->assertOK();
            $response->assertSee($heading);
        }
    }

    public function testRolePortalsRequireShieldAuthentication(): void
    {
        foreach ([
            '/myadmin/students',
            '/myadmin/deleted-records',
            '/myadmin/deleted-records/students',
            '/myadmin/audit-log',
            '/instructor/attendance',
            '/instructor/attendance/windows/1',
            '/instructor/attendance/windows/1/2026-12-12',
            '/student/attendance',
        ] as $path) {
            $this->get($path)->assertRedirect();
        }
    }

    public function testMaintenancePageIncludesVisibleReturnAction(): void
    {
        $response = $this->get('/maintenance');
        $response->assertOK();
        $response->assertSee('Temporary maintenance');
        $response->assertSee('Return to login');
        $response->assertSee('Check database status');
    }
}
