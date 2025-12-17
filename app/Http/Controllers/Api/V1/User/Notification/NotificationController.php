<?php

namespace App\Http\Controllers\Api\V1\User\Notification;

use App\DTOs\User\Notification\ListNotificationsDTO;
use App\DTOs\User\Notification\UpdateFcmTokenDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\Notification\UpdateFcmTokenRequest;
use App\Http\Resources\Api\V1\Guest\Notification\NotificationCollection;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Notification\GetNotificationListService;
use App\Services\Notification\MarkAllNotificationAsReadService;
use App\Services\Notification\UpdateFcmTokenService;
use App\Services\User\GetAuthService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public UpdateFcmTokenService $updateFcmTokenService;
    private GetNotificationListService $getNotificationListService;
    private MarkAllNotificationAsReadService $markAllNotificationAsRead;

    public function __construct(
        UpdateFcmTokenService $updateFcmTokenService,
        GetNotificationListService $getNotificationListService,
        MarkAllNotificationAsReadService $markAllNotificationAsRead
    )
    {
        $this->updateFcmTokenService = $updateFcmTokenService;
        $this->getNotificationListService = $getNotificationListService;
        $this->markAllNotificationAsRead = $markAllNotificationAsRead;
    }


    public function index(Request  $request)
    {
        try {
            DB::beginTransaction();
            $currentUser = (new GetAuthService())->execute();

            $request->merge(['paginated' => true, 'userId' => $currentUser->id]);
            $dto = new ListNotificationsDTO($request->all());

            $list = $this->getNotificationListService->setDto($dto)->execute();

            $this->markAllNotificationAsRead->setUserId($currentUser->id)->execute();

            $notificationsList = (new NotificationCollection($list, $dto->getIsPaginated()));
            DB::commit();
            return (new DataResponse(
                $notificationsList->toArray()
            ))->toJson();
        } catch (Exception|Throwable $e) {
            DB::rollBack();
            return (new ErrorResponse(__('something went wrong'), null, \Symfony\Component\HttpFoundation\Response::HTTP_BAD_REQUEST))->toJson();
        }

    }

    public function updateFcmToken(UpdateFcmTokenRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $currentUser = (new GetAuthService())->execute();

            $dto = new UpdateFcmTokenDto(
                array_merge($request->validated(),
                    [
                        'userId' => $currentUser->id,
                        'platform' => $request->header('Platform'),
                        'language' => $request->header('Accept-Language'),
                    ])
            );

            $this->updateFcmTokenService->setDto($dto)->execute();
            DB::commit();
            return (new DataResponse(__('token updated successfully')))->toJson();

        } catch (Exception $e) {
            DB::rollBack();
            return (new ErrorResponse(__('something went wrong'), null, \Symfony\Component\HttpFoundation\Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

}
