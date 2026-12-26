<?php

class DashboardController extends Controller
{
    private const SECTIONS = [
        'daily-overview' => [
            'label'      => 'Daily Overview',
            'permission' => 'view_daily_overview',
            'dataMethod' => 'getDailyOverview',
            'partial'    => 'daily-overview',
        ],
        'ecommerce-overview' => [
            'label'      => 'eCommerce Overview',
            'permission' => 'view_ecommerce_overview',
            'dataMethod' => 'getEcommerceOverview',
            'partial'    => 'ecommerce-overview',
        ],
        'system-overview' => [
            'label'      => 'System Overview',
            'permission' => 'view_system_overview',
            'dataMethod' => 'getSystemOverview',
            'partial'    => 'system-overview',
        ],
        'manager-summary' => [
            'label'      => 'Manager Summary',
            'permission' => 'view_manager_summary',
            'dataMethod' => 'getManagerSummary',
            'partial'    => 'manager-summary',
        ],
    ];

    private const DEFAULT_SECTION_BY_ROLE = [
        'receptionist'    => 'daily-overview',
        'ecommerce_admin' => 'ecommerce-overview',
        'super_admin'     => 'system-overview',
        'manager'         => 'manager-summary',
    ];

    public function showDashboardIndexScreen(): void
    {
        $permissions = $_SESSION['permissions'] ?? [];
        $roleName = $_SESSION['role_name'] ?? null;

        $visibleSections = array_filter(
            self::SECTIONS,
            fn(array $section): bool =>
                in_array($section['permission'], $permissions, true)
        );

        $requested = $_GET['section'] ?? null;

        if (is_string($requested) && isset($visibleSections[$requested])) {
            $activeKey = $requested;
        } else {
            $roleDefault = self::DEFAULT_SECTION_BY_ROLE[$roleName] ?? null;

            $activeKey = ($roleDefault !== null && isset($visibleSections[$roleDefault]))
                ? $roleDefault
                : array_key_first($visibleSections);
        }

        $activeSection = self::SECTIONS[$activeKey];
        $reportingService = new ReportingService();
        $reportError = null;
        $data = [];

        try {
            if ($activeKey === 'manager-summary') {
                $fromDate = isset($_GET['from']) && is_string($_GET['from'])
                    ? trim($_GET['from'])
                    : date('Y-m-01');

                $toDate = isset($_GET['to']) && is_string($_GET['to'])
                    ? trim($_GET['to'])
                    : date('Y-m-d');

                $today = date('Y-m-d');

            $data = [
            'fromDate' => $fromDate,
            'toDate'   => $toDate,
        ];

        $data['overview'] = $reportingService->getReportsOverviewData(
            $fromDate,
            $toDate,
            $today
        );

        $data['atRiskMembers'] = $reportingService->getAtRiskMembers($today);

        $data['attendanceHeatmap'] = $reportingService->getAttendanceHeatmap(
            $fromDate,
            $toDate
        );

        $data['instructors'] = $reportingService->getInstructorPerformance(
            $fromDate,
            $toDate
        );    
            } else {
                $data = $reportingService->{$activeSection['dataMethod']}();
            }
        } catch (InvalidArgumentException $e) {
            if ($activeKey === 'manager-summary') {
                http_response_code(400);
            }

            $reportError = $e->getMessage();
        } catch (PDOException $e) {
            error_log('Manager report query failed: ' . $e->getMessage());
            http_response_code(500);
            $reportError = 'The manager report could not be loaded. Please try again.';
        }

        $this->render('staff/dashboard/index', 'staff-layout', [
            'pageTitle'       => $activeSection['label'],
            'visibleSections' => $visibleSections,
            'activeKey'       => $activeKey,
            'activeSection'   => $activeSection,
            'data'            => $data,
            'reportError'     => $reportError,
        ]);
    }
}