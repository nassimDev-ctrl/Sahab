<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\DeviceToken;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = AdminNotification::all();
        return view('admin.settings.notifications', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = [
            'title' => $request->title,
            'description' => $request->description,
        ];
        if (!empty($request->image)) {
            $data['image'] = $request->image;
        }

        AdminNotification::updateOrCreate(
            ['id' => $request->_id],
            $data
        );

        $tokens = DeviceToken::where('is_allowed', true)->pluck('token')->toArray();

        $this->sendNotification($tokens, $request->title, $request->description);


        return response()->json(['status' => 200, 'message' => ' تم حفظ البيانات بنجاح    .']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    function sendNotification($fcm, $title, $body)
    {
        $fcmUrl = "https://fcm.googleapis.com/fcm/send";

        $apiKey = 'AAAA0FMLOcg:APA91bE3ZnLsY5JQPTx9qDghvzR8GjzlRbZazhDhO_AQiJvVZNjBRi5tpgBodyJ0L7YVFkY6Io3oyAmnZPHwq04Dj9KsiIKwv6r-xlv_k_ReP9hI3ygdL7h_gT7WQ0ezW_FLL19Iu1DS';

        $data =  [
            "registration_ids" => $fcm,
            "notification" =>  [
                "body" => $body,
                "OrganizationId" => "2",
                "sound" => "sound_the_alarm.mp3",
                "channel_id" => "com.fd",
                "channel_name" => "fd",
                "content_available" => true,
                "priority" => "high",

                "title" => $title,
            ],
            "data" =>  [
                "priority" => "high",
                "content_available" => true,
                "bodyText" => $body,
                "title" => $title,
                "tag" => now()
            ]

        ];
        $encodedData = json_encode($data);

        $headers = [
            'Authorization:key=' . $apiKey,
            'Content-Type: application/json',
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $fcmUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        // Disabling SSL Certificate support temporarly
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
        // Execute post
        $result = curl_exec($ch);

        curl_close($ch);
        if ($result === FALSE) {
            return false;
        }

    }

}
