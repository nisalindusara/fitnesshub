<?php

class AnalyticsController extends Controller
{
    public function showUserAnalyticsScreen(): void
    {
        $this->render('analytics_module/user_analytics', 'member-layout');
    }

    public function showMemberAnalyticsScreen(): void
    {
        $this->render('analytics_module/member_analytics', 'member-layout');
    }

    public function MemberPerformanceScreen(): void
    {
        $this->render('analytics_module/member_performance', 'staff-layout');
    }

    public function showReportsScreen(): void
    {
        $fromDate = $this->reportDateInput('from', date('Y-m-01'));
        $toDate = $this->reportDateInput('to', date('Y-m-d'));

        $overview = null;
        $reportError = null;
        $memberOptions = [];

        try {
            $reportingService = new ReportingService();

            $overview = $reportingService->getReportsOverviewData(
                $fromDate,
                $toDate,
                $toDate
            );

            $memberOptions = $reportingService->getMemberOptions();
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            $reportError = $e->getMessage();
        } catch (PDOException $e) {
            error_log('Reports overview query failed: ' . $e->getMessage());
            http_response_code(500);
            $reportError = 'The report could not be loaded. Please try again.';
        }catch (Throwable $e) {
            error_log('Reports overview failed: ' . $e->getMessage());
            http_response_code(500);
            $reportError = 'The report could not be loaded. Please try again.';
        }

        $this->render('analytics_module/reports', 'staff-layout', [
            'pageTitle'   => 'Reports',
            'fromDate'    => $fromDate,
            'toDate'      => $toDate,
            'overview'    => $overview,
            'reportError' => $reportError,
            'memberOptions' => $memberOptions,
        ]);
    }

    private function reportDateInput(string $key, string $default): string
    {
        if (!isset($_GET[$key]) || !is_string($_GET[$key])) {
            return $default;
        }

        return trim($_GET[$key]);
    }

    // Members likely to cancel. Not connected to the database yet — shows sample data.
    public function showAtRiskMembersScreen(): void
    {
        $asOfDate = $this->reportDateInput('as_of', date('Y-m-d'));
        $members = null;
        $reportError = null;

        try {
            $members = (new ReportingService())->getAtRiskMembers($asOfDate);
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            $reportError = $e->getMessage();
        } catch (PDOException $e) {
            error_log('At-risk report query failed: ' . $e->getMessage());
            http_response_code(500);
            $reportError = 'The report could not be loaded. Please try again.';
        } catch (Throwable $e) {
            error_log('At-risk report failed: ' . $e->getMessage());
            http_response_code(500);
            $reportError = 'The report could not be loaded. Please try again.';
        }

        $this->render('analytics_module/at_risk_members', 'staff-layout', [
            'pageTitle'   => 'At-Risk Members',
            'asOfDate'    => $asOfDate,
            'members'     => $members,
            'reportError' => $reportError,
        ]);
    }
}
