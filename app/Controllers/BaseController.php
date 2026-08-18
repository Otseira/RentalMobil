<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $request;
    protected $session;
    protected $helpers = ['url', 'form', 'tanggal'];
    protected $userId;
    protected $userRole;
    protected $userName;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->session  = session();
        $this->userId   = $this->session->get('id_user');
        $this->userRole = $this->session->get('role');
        $this->userName = $this->session->get('nama');
    }

    /**
     * Render view dengan layout
     */
    protected function renderView(string $view, array $data = [], string $layout = 'main'): string
    {
        $data['content'] = view($view, $data);
        $data['currentUser'] = [
            'id'   => $this->userId,
            'nama' => $this->userName,
            'role' => $this->userRole,
        ];

        return view("layouts/{$layout}", $data);
    }

    /**
     * JSON response untuk AJAX
     */
    protected function jsonResponse(array $data, int $statusCode = 200): \CodeIgniter\HTTP\ResponseInterface
    {
        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON([
                'success' => $data['success'] ?? true,
                'message' => $data['message'] ?? '',
                'data'    => $data['data'] ?? null,
            ]);
    }

    /**
     * Redirect dengan flash message
     */
    protected function redirectWithMessage(string $to, string $type, string $message)
    {
        return redirect()->to($to)->with($type, $message);
    }
}
