<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Models\M_web_detail;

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

    protected $webDetail;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Load web detail for all views
        $this->webDetail = new M_web_detail();
        $webData = $this->webDetail->getWebDetail();
        
        // Share web detail to all views using CodeIgniter's view data
        $this->data = $webData;

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
    }
    
    /**
     * Override view method to automatically include web detail
     */
    public function view(string $view, array $data = [], array $options = []): string
    {
        // Merge web detail with view data
        $mergedData = array_merge($this->data ?? [], $data);
        return parent::view($view, $mergedData, $options);
    }
}
