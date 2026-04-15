<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\UsefulLinksInterface;

class UsefulLinksController extends Controller
{
        protected $service;
    
        public function __construct(UsefulLinksInterface $service)
        {
            $this->service = $service;
        }

        public function createLinkCategory(Request $request)
        {
            $data = $request->validate([
                'CategName' => 'required|string|max:255',
            ]);
    
            $category = $this->service->createLinkCategory($data);
    
            return response()->json($category, 201);
        }

            public function getCategoriesWithLinks()
    {
        $categories = $this->service->getCategoriesWithLinks();
        return response()->json($categories);
    }

    public function createLinksForACategory(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:category_used_links,id',
            'title' => 'required|string|max:255',
            'url' => 'required|url|max:255',
        ]);

        try {
            $link = $this->service->createLinksForACategory($data);
            return response()->json($link, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
        public function deletecategory($id)
        {
            try {
                $this->service->deletecategory($id);
                return response()->json(['message' => 'Links related to category deleted successfully']);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
        }
        public function deleteLink($id)
        {
            try {
                $this->service->deleteLink($id);
                return response()->json(['message' => 'Link deleted successfully']);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
        }
}
