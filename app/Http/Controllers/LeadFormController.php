<?php

namespace App\Http\Controllers;

use App\Models\Services;
use App\Http\Controllers\Controller;
use App\Models\Projects;

class LeadFormController extends Controller
{
    public function services()
    {
        $services = Services::limit(6)->orderBy('id', 'asc')->get();
        return response()->json([
            'data' => $services,
            'message' => 'services successfully retrieved',
            'status' => 'success'
        ], 200);
    }
    public function projects()
    {
        $projects = Projects::limit(6)->orderBy('id', 'desc')->get();
        return response()->json([
            'data' => $projects,
            'message' => 'projects successfully retrieved',
            'status' => 'success'
        ], 200);
    }
}
