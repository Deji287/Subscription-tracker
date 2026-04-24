<?php

namespace App\Traits;

trait ApiResponse
{
    protected function successResponse($data, $message = null, $httpStatus = 200)
    {
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message
        ], $httpStatus);
    }

    protected function successResponseWithPagination($pagination, $data, $message = null, $httpStatus = 200)
    {
        return response()->json([
            'success' => true,
            'data' => $this->getPaginationData($pagination, $data),
            'message' => $message
        ], $httpStatus);
    }

    protected function getPaginationData($pagination, $data)
    {
        $pagination = [
            "currentPage" => $pagination->currentPage(),
            "numberPerPage" => $pagination->perPage(),
            "hasPrevious" => $pagination->currentPage() > 1,
            "previousPage" => $pagination->currentPage() - 1,
            "hasNext" => $pagination->currentPage() < $pagination->lastPage(),
            "nextPage" => $pagination->currentPage() + 1,
            "lastPage" => $pagination->lastPage()
        ];
        return [
            "itemList" => $data,
            "pagination" => $pagination
        ];
    }

    protected function errorResponse($message = null, $httpStatus = 422)
    {
        return response()->json([
            'success' => false,
            'message' => is_array($message) ? str_replace(".", "", implode("; ", $message)) : $message,
        ], $httpStatus);
    }

    protected function errorResponseWithData($data, $message = null)
    {
        return response()->json([
            'success' => false,
            'data' => $data,
            'message' => is_array($message) ? str_replace(".", "", implode("; ", $message)) : $message,
        ], 200);
    }
}
