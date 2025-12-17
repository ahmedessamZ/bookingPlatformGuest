<?php

namespace App\Http\Controllers\Api\V1\Host\Notification;

use App\DTOs\Host\Notification\ListNotificationsDTO;
use App\DTOs\Host\Notification\UpdateFcmTokenDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Host\Notification\UpdateFcmTokenRequest;
use App\Http\Resources\Api\V1\Host\Notification\NotificationCollection;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Notification\GetNotificationListService;
use App\Services\Notification\MarkAllNotificationAsReadService;
use App\Services\Notification\UpdateFcmTokenService;
use App\Services\User\GetAuthService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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
            $currentUser = (new GetAuthService())->execute();

            $dto = new ListNotificationsDTO($request->all());

            $list = $this->getNotificationListService->setDto($dto)->execute();

            $this->markAllNotificationAsRead->setUserId($currentUser->id)->execute();

            $notificationsList = (new NotificationCollection($list));
            return (new DataResponse(
                $notificationsList->toArray()
            ))->toJson();
        } catch (Exception|Throwable $e) {
            Log::error(__CLASS__ . " | " . $e->getMessage(), $e->getTrace());
            return (new ErrorResponse(__('something went wrong'), null, \Symfony\Component\HttpFoundation\Response::HTTP_BAD_REQUEST))->toJson();
        }

    }

    public function updateFcmToken(UpdateFcmTokenRequest $request): JsonResponse
    {
        try {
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
            return (new DataResponse(__('token updated successfully')))->toJson();

        } catch (Exception $e) {
            Log::error(__CLASS__ . " | " . $e->getMessage(), $e->getTrace());
            return (new ErrorResponse(__('something went wrong'), null, \Symfony\Component\HttpFoundation\Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

}
