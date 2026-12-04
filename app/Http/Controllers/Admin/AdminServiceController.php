<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Service\StoreServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;
use App\Models\Service;
use App\Services\ServiceManagementService;

class AdminServiceController extends Controller
{
    public function __construct(
        protected ServiceManagementService $serviceManagement
    ) {
    }

    /**
     * Список послуг.
     */
    public function index()
    {
        $services = $this->serviceManagement
            ->getAdminServices();

        return view(
            'admin.services.index',
            compact('services')
        );
    }

    /**
     * Форма створення послуги.
     */
    public function create()
    {
        return view(
            'admin.services.create'
        );
    }

    /**
     * Збереження нової послуги.
     */
    public function store(
        StoreServiceRequest $request
    ) {
        $this->serviceManagement
            ->create(
                $request->validated()
            );

        return redirect()
            ->route('admin.services.index')
            ->with(
                'success',
                'Послугу успішно додано.'
            );
    }

    /**
     * Форма редагування послуги.
     */
    public function edit(
        Service $service
    ) {
        return view(
            'admin.services.edit',
            compact('service')
        );
    }

    /**
     * Оновлення послуги.
     */
    public function update(
        UpdateServiceRequest $request,
        Service $service
    ) {
        $this->serviceManagement
            ->update(
                $service,
                $request->validated()
            );

        return redirect()
            ->route('admin.services.index')
            ->with(
                'success',
                'Послугу успішно оновлено.'
            );
    }

    /**
     * Видалення послуги.
     */
    public function destroy(
        Service $service
    ) {
        $deleted = $this->serviceManagement
            ->delete($service);

        if (!$deleted) {
            return redirect()
                ->route('admin.services.index')
                ->with(
                    'error',
                    'Цю послугу неможливо видалити, оскільки на неї вже є записи. Ви можете зробити її неактивною.'
                );
        }

        return redirect()
            ->route('admin.services.index')
            ->with(
                'success',
                'Послугу успішно видалено.'
            );
    }


    public function toggleActive(Service $service)
    {
        $service = $this->serviceManagement->toggleActive($service);

        $message = $service->is_active
            ? 'Процедуру успішно активовано.'
            : 'Процедуру приховано.';

        return redirect()
            ->route('admin.services.index')
            ->with('success', $message);
    }

}
