<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\ClientIndexRequest;
use App\Http\Requests\Client\ShowClientRequest;
use App\Services\ClientManagementService;

class AdminClientController extends Controller
{
    public function __construct(
        protected ClientManagementService $clientManagement
    ) {
    }

    /**
     * Список клієнтів.
     */
    public function index(
        ClientIndexRequest $request
    ) {
        $clients = $this->clientManagement
            ->getClients(
                $request->validated('search')
            );

        return view(
            'admin.clients.index',
            compact('clients')
        );
    }

    /**
     * Перегляд клієнта та історія записів.
     */
    public function show(
        ShowClientRequest $request
    ) {
        $data = $request->validated();

        $clientData =
            $this->clientManagement
                ->getClientDetails(
                    $data['name'],
                    $data['phone']
                );

        abort_if(
            $clientData === null,
            404
        );

        return view(
            'admin.clients.show',
            [
                'client' =>
                    $clientData['client'],

                'bookings' =>
                    $clientData['bookings'],
            ]
        );
    }
}
