<?php

namespace App\Http\Controllers\Api;

use App\Actions\TicketTier\CreateTicketTierAction;
use App\Actions\TicketTier\DeleteTicketTierAction;
use App\Actions\TicketTier\PublishTicketTierAction;
use App\Actions\TicketTier\UpdateTicketTierAction;
use App\Data\TicketTier\CreateTicketTierData;
use App\Data\TicketTier\UpdateTicketTierData;
use App\Http\Resources\ApiResponseResource;
use App\Http\Resources\TicketTierResource;
use App\Models\TicketTier;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;
use Throwable;

class TicketTierController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', TicketTier::class);

        $ticketTiers = QueryBuilder::for(TicketTier::class)
            ->allowedFilters([
                AllowedFilter::exact('event_id'),
                AllowedFilter::callback('channel', function ($query, $value) {
                    if (is_string($value)) {
                        $query->availableOnChannel($value);
                    }
                }),
            ])
            ->allowedSorts(['name', 'price', 'created_at'])
            ->allowedIncludes(['event'])
            ->defaultSort('-created_at')
            ->paginate($request->query('per_page', 15))
            ->withQueryString();

        return TicketTierResource::collection($ticketTiers);
    }

    public function store(Request $request, CreateTicketTierAction $action)
    {
        $this->authorize('create', TicketTier::class);

        DB::beginTransaction();

        try {
            $data = CreateTicketTierData::factory()->alwaysValidate()->from($request->all());
            $ticketTier = $action->execute($data);
            DB::commit();

            return new ApiResponseResource([
                'message' => __('Ticket tier created successfully.'),
                'data' => new TicketTierResource($ticketTier),
            ]);
        } catch (Throwable $exception) {
            if ($exception instanceof \Illuminate\Validation\ValidationException) {
                DB::rollBack();
                throw $exception;
            }

            DB::rollBack();
            Log::error('Failed to create ticket tier', ['exception' => $exception]);
            throw new \RuntimeException(__('Unable to create ticket tier.'));
        }
    }

    public function show(TicketTier $ticketTier)
    {
        $this->authorize('view', $ticketTier);

        return new TicketTierResource($ticketTier->load('event'));
    }

    public function update(Request $request, TicketTier $ticketTier, UpdateTicketTierAction $action)
    {
        $this->authorize('update', $ticketTier);

        DB::beginTransaction();

        try {
            $data = UpdateTicketTierData::factory()->alwaysValidate()->from($request->all());
            $ticketTier = $action->execute($ticketTier, $data);
            DB::commit();

            return new ApiResponseResource([
                'message' => __('Ticket tier updated successfully.'),
                'data' => new TicketTierResource($ticketTier),
            ]);
        } catch (Throwable $exception) {
            if ($exception instanceof \Illuminate\Validation\ValidationException) {
                DB::rollBack();
                throw $exception;
            }

            DB::rollBack();
            Log::error('Failed to update ticket tier', ['exception' => $exception]);
            throw new \RuntimeException(__('Unable to update ticket tier.'));
        }
    }

    public function destroy(TicketTier $ticketTier, DeleteTicketTierAction $action)
    {
        $this->authorize('delete', $ticketTier);

        DB::beginTransaction();

        try {
            $action->execute($ticketTier);
            DB::commit();

            return new ApiResponseResource([
                'message' => __('Ticket tier deleted successfully.'),
                'data' => null,
            ]);
        } catch (Throwable $exception) {
            DB::rollBack();
            Log::error('Failed to delete ticket tier', ['exception' => $exception]);
            throw new \RuntimeException(__('Unable to delete ticket tier.'));
        }
    }

    public function publish(TicketTier $ticketTier, PublishTicketTierAction $action)
    {
        $this->authorize('publish', $ticketTier);

        DB::beginTransaction();

        try {
            $ticketTier = $action->execute($ticketTier);
            DB::commit();

            return new ApiResponseResource([
                'message' => __('Ticket tier published successfully.'),
                'data' => new TicketTierResource($ticketTier),
            ]);
        } catch (Throwable $exception) {
            DB::rollBack();
            Log::error('Failed to publish ticket tier', ['exception' => $exception]);
            throw new \RuntimeException(__('Unable to publish ticket tier.'));
        }
    }
}
