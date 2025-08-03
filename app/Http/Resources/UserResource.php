<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public static $wrap = 'data';

    protected $message;

    protected $status;

    public function __construct($resource, $message = null)
    {
        parent::__construct($resource);
        $this->message = $message;
    }

    public function toArray(Request $request): array
    {
        $data = [];
        $this->status = 'error';
        if (isset($this->id)) {
            $this->status = 'success';
            $data = [
                'id' => $this->id,
                'name' => $this->name,
                'auth_token' => $this->auth_token,
                'email' => $this->email,
            ];
        }

        return $data;
    }

    public function with($request)
    {
        return [
            'message' => $this->message ?? '',
            'status' => $this->status,
        ];
    }
}
