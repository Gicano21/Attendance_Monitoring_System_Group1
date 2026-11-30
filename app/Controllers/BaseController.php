<?php

namespace App\Controllers;

use App\Services\AttendanceMonitorService;
use App\Services\AttendanceTimeInService;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use RuntimeException;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');

        $path = '/' . trim($request->getUri()->getPath(), '/');
        if (
            ENVIRONMENT === 'testing'
            || $request instanceof CLIRequest
            || strtolower($request->getMethod()) !== 'get'
            || str_ends_with($path, '/tasks/attendance-monitor')
        ) {
            return;
        }

        try {
            if (!AttendanceMonitorService::isCheckDue()) {
                return;
            }

            $recorded = (new AttendanceMonitorService(
                new AttendanceTimeInService(db_connect())
            ))->runIfDue();

            if ($recorded !== null && $recorded > 0) {
                log_message('info', 'Attendance monitor recorded {count} time-in(s).', [
                    'count' => $recorded,
                ]);
            }
        } catch (RuntimeException $exception) {
            log_message('error', 'Opportunistic attendance monitor failed: {message}', [
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
