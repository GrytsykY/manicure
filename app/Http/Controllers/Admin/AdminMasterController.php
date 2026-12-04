<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreMasterRequest;
use App\Http\Requests\Master\UpdateMasterRequest;
use App\Models\Master;
use App\Services\MasterManagementService;

class AdminMasterController extends Controller
{
    public function __construct(
        protected MasterManagementService $masterService
    ) {
    }

    /**
     * Список майстрів.
     */
    public function index()
    {
        $masters =
            $this->masterService
                ->getAdminMasters();

        return view(
            'admin.masters.index',
            compact('masters')
        );
    }

    /**
     * Форма створення майстра.
     */
    public function create()
    {
        $services =
            $this->masterService
                ->getServicesForForm();

        return view(
            'admin.masters.create',
            compact('services')
        );
    }

    /**
     * Збереження нового майстра.
     */
    public function store(
        StoreMasterRequest $request
    ) {
        $this->masterService
            ->create(
                $request->validated()
            );

        return redirect()
            ->route(
                'admin.masters.index'
            )
            ->with(
                'success',
                'Майстра успішно додано.'
            );
    }

    /**
     * Форма редагування майстра.
     */
    public function edit(
        Master $master
    ) {
        $services =
            $this->masterService
                ->getServicesForForm();

        $selectedServices =
            $this->masterService
                ->getSelectedServiceIds(
                    $master
                );

        return view(
            'admin.masters.edit',
            compact(
                'master',
                'services',
                'selectedServices'
            )
        );
    }

    /**
     * Оновлення майстра.
     */
    public function update(
        UpdateMasterRequest $request,
        Master $master
    ) {
        $this->masterService
            ->update(
                $master,
                $request->validated()
            );

        return redirect()
            ->route(
                'admin.masters.index'
            )
            ->with(
                'success',
                'Дані майстра успішно оновлено.'
            );
    }

    /**
     * Видалення майстра.
     */
    public function destroy(
        Master $master
    ) {
        $this->masterService
            ->delete(
                $master
            );

        return redirect()
            ->route(
                'admin.masters.index'
            )
            ->with(
                'success',
                'Майстра успішно видалено.'
            );
    }
}
