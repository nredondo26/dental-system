<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditMiddleware
{
    protected array $auditableActions = [
        'patients.store'      => ['model' => \App\Models\Patient::class, 'action' => 'created'],
        'patients.update'     => ['model' => \App\Models\Patient::class, 'action' => 'updated'],
        'patients.destroy'    => ['model' => \App\Models\Patient::class, 'action' => 'deleted'],
        'invoices.store'      => ['model' => \App\Models\Invoice::class, 'action' => 'created'],
        'invoices.update'     => ['model' => \App\Models\Invoice::class, 'action' => 'updated'],
        'invoices.destroy'    => ['model' => \App\Models\Invoice::class, 'action' => 'deleted'],
        'appointments.store'  => ['model' => \App\Models\Appointment::class, 'action' => 'created'],
        'appointments.update' => ['model' => \App\Models\Appointment::class, 'action' => 'updated'],
        'appointments.destroy' => ['model' => \App\Models\Appointment::class, 'action' => 'deleted'],
        'admin.clinics.store' => ['model' => \App\Models\Clinic::class, 'action' => 'created'],
        'admin.clinics.update' => ['model' => \App\Models\Clinic::class, 'action' => 'updated'],
        'admin.users.store'   => ['model' => \App\Models\User::class, 'action' => 'created'],
        'admin.users.update'  => ['model' => \App\Models\User::class, 'action' => 'updated'],
        'admin.users.destroy' => ['model' => \App\Models\User::class, 'action' => 'deleted'],
    ];

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        $route = $request->route();
        if (!$route) return;

        $routeName = $route->getName();
        if (!$routeName || !isset($this->auditableActions[$routeName])) return;

        $config = $this->auditableActions[$routeName];
        $method = strtolower($request->method());

        // Only audit write methods
        if (!in_array($method, ['post', 'put', 'patch', 'delete'])) return;

        // For update/delete we need the model from the route
        $model = null;
        $modelId = null;
        $oldValues = null;
        $newValues = null;

        if (in_array($config['action'], ['updated', 'deleted'])) {
            $routeParam = $this->getRouteParam($route, $config['model']);
            if ($routeParam) {
                $model = $routeParam;
                $modelId = $model->id;
                $oldValues = $model->getOriginal();
            }
        }

        if ($config['action'] === 'created' && $response->isSuccessful()) {
            $model = $config['model']::latest()->first();
            $modelId = $model?->id;
        }

        if ($config['action'] === 'updated' && $response->isSuccessful()) {
            $newValues = $model?->getChanges();
        }

        $description = $this->buildDescription($config, $model, $request);

        AuditLog::create([
            'user_id'    => auth()->id(),
            'clinic_id'  => auth()->user()?->clinic_id,
            'action'     => $config['action'],
            'model_type' => $config['model'],
            'model_id'   => $modelId,
            'description' => $description,
            'old_values'  => $oldValues,
            'new_values'  => $newValues,
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
        ]);
    }

    private function getRouteParam($route, string $modelClass)
    {
        foreach ($route->parameters() as $param) {
            if ($param instanceof $modelClass) {
                return $param;
            }
        }
        return null;
    }

    private function buildDescription(array $config, $model, Request $request): string
    {
        $userName = auth()->user()?->name ?? 'Sistema';
        $modelName = class_basename($config['model']);

        return match ($config['action']) {
            'created' => "{$userName} creó {$modelName} #{$model?->id}",
            'updated' => "{$userName} actualizó {$modelName} #{$model?->id}",
            'deleted' => "{$userName} eliminó {$modelName} #{$model?->id}",
            default => "{$userName} ejecutó {$config['action']} en {$modelName}",
        };
    }
}
