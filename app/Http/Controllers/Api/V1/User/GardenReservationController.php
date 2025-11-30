<?php

namespace App\Http\Controllers\Api\V1\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\GardenReservation;
use App\Models\Garden;
use App\Models\GardenFavourite;
use App\Models\Admin\Category;
use App\Http\Helpers\Api\Helpers as ApiResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;

class GardenReservationController extends Controller
{
    // Create reservation (allow guest)
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'garden_id' => 'required|integer|exists:gardens,id',
            'tickets_count' => 'required|integer|min:1',
            'adults' => 'required|integer|min:0',
            'children' => 'required|integer|min:0',
            'visit_date' => 'required|date',
            'visit_time' => 'nullable|string',
            'activities' => 'nullable|array', // array of {category_id, quantity}
            'guest_name' => 'nullable|string|max:191',
            'guest_phone' => 'nullable|string|max:60',
            'guest_email' => 'nullable|email',
            'note' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return ApiResponse::onlyError(['error' => $validator->errors()->all()]);
        }

        $data = $validator->validated();

        // Resolve authenticated user from common sources (request user, auth helper)
        // and as a fallback from a provided Sanctum token (either bearer or `token` param).
        $authUser = $request->user() ?: (auth()->check() ? auth()->user() : null);

        if (!$authUser) {
            // check for token param or bearer token and resolve Sanctum personal access token
            $providedToken = $request->input('token') ?: $request->bearerToken();
            if (!empty($providedToken)) {
                try {
                    $pat = PersonalAccessToken::findToken($providedToken);
                    if ($pat && $pat->tokenable) {
                        $authUser = $pat->tokenable;
                    }
                } catch (\Exception $e) {
                    // ignore token lookup errors and leave $authUser null
                }
            }
        }

        $guestName = $data['guest_name'] ?? null;
        $guestPhone = $data['guest_phone'] ?? null;
        $guestEmail = $data['guest_email'] ?? null;

        if ($authUser) {
            if (empty($guestName)) {
                $guestName = $authUser->fullname ?? trim(($authUser->firstname ?? '') . ' ' . ($authUser->lastname ?? '')) ?: null;
            }
            if (empty($guestPhone)) {
                $guestPhone = $authUser->phone ?? ($authUser->phone ?? null);
            }
            if (empty($guestEmail)) {
                $guestEmail = $authUser->email ?? null;
            }
        }
        $garden = Garden::find($data['garden_id']);

        DB::beginTransaction();
        try {
            $reservation = GardenReservation::create([
                'user_id' => auth()->check() ? auth()->id() : null,
                'garden_id' => $garden->id,
                'tickets_count' => $data['tickets_count'],
                'adults' => $data['adults'],
                'children' => $data['children'],
                'visit_date' => $data['visit_date'],
                'visit_time' => $data['visit_time'] ?? null,
                'note' => $data['note'] ?? null,
                'guest_name' => $guestName,
                'guest_phone' => $guestPhone,
                'guest_email' => $guestEmail,
                'total_price' => 0,
                'status' => 'pending',
            ]);

            $total = 0;

            // ticket price per adult (children free)
            $ticketPrice = $garden->ticket_price ?? 0;
            $total += ($data['adults'] * $ticketPrice);

            // handle activities: array of ['category_id' => id, 'quantity' => n]
            if (!empty($data['activities']) && is_array($data['activities'])) {
                foreach ($data['activities'] as $act) {
                    $catId = $act['category_id'] ?? null;
                    $qty = intval($act['quantity'] ?? 1);
                    if (!$catId) continue;
                    $category = Category::find($catId);
                    if (!$category) continue;
                    $price = $category->price ?? 0;
                    $total += ($price * $qty);
                    $reservation->categories()->attach($catId, ['quantity' => $qty, 'price' => $price]);
                }
            }

            $reservation->total_price = $total;
            $reservation->save();

            DB::commit();

            $invoice = $this->formatInvoice($reservation);

            return ApiResponse::success(['success' => [__('Reservation created')]], ['reservation' => $invoice]);

        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::onlyError(['error' => [$e->getMessage()]]);
        }
    }

    // list reservations for authenticated user (or all public recent)
    public function list(Request $request)
    {
        $userId = auth()->check() ? auth()->id() : null;
        $query = GardenReservation::with('garden','categories');
        if ($userId) {
            $query->where('user_id', $userId);
        }
        $reservations = $query->orderBy('id','desc')->get()->map(function($r){
            return $this->formatInvoice($r);
        });

        return ApiResponse::success(['success' => [__('Reservations fetched')]], ['reservations' => $reservations]);
    }

    public function show(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|exists:garden_reservations,id',
        ]);
        if ($validator->fails()) return ApiResponse::onlyError(['error' => $validator->errors()->all()]);
        $reservation = GardenReservation::with('garden','categories')->find($request->id);
        if (!$reservation) return ApiResponse::onlyError(['error' => [__('Reservation not found')]]);

        return ApiResponse::success(['success' => [__('Reservation fetched')]], ['reservation' => $this->formatInvoice($reservation)]);
    }

    protected function formatInvoice(GardenReservation $r)
    {
        $items = [];
        // entry (adults only)
        if ($r->adults > 0) {
            $items[] = [
                'label' => __('Garden Entry (Adults)'),
                'quantity' => $r->adults,
                'unit_price' => $r->garden->ticket_price ?? 0,
                'total' => ($r->garden->ticket_price ?? 0) * $r->adults,
            ];
        }
        // activities
        foreach ($r->categories as $c) {
            $items[] = [
                'label' => $c->title_en ?? $c->name,
                'quantity' => $c->pivot->quantity,
                'unit_price' => $c->pivot->price,
                'total' => $c->pivot->price * $c->pivot->quantity,
            ];
        }

        return [
            'id' => $r->id,
            'user_id' => $r->user_id,
            'garden' => ['id' => $r->garden->id, 'title' => $r->garden->data?->language?->en->title ?? $r->garden->data?->language?->ar->title ?? $r->garden->name ?? ''],
            'visit_date' => $r->visit_date?->format('Y-m-d'),
            'visit_time' => $r->visit_time,
            'adults' => $r->adults,
            'children' => $r->children,
            'guest_name' => $r->guest_name,
            'guest_phone' => $r->guest_phone,
            'guest_email' => $r->guest_email,
            'items' => $items,
            'total_price' => $r->total_price,
            'status' => $r->status,
            'created_at' => $r->created_at,
        ];
    }
}
