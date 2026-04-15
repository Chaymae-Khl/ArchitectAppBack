<?php

namespace App\Services;
 
use Illuminate\Support\Collection;
use App\Interfaces\UsefulLinksInterface;
 use App\Models\CategoryUsedLink;
 use App\Models\UsefulLink;

class UsefulLinksService implements UsefulLinksInterface
{
      public function createLinkCategory(array $data){
        return CategoryUsedLink::create($data);
        }

        public function getCategoriesWithLinks()
        {
        return CategoryUsedLink::with('UsefulLinks')->get();

        }
            public function createLinksForACategory(array $data)
            {
                $category = CategoryUsedLink::find($data['category_id']);
                if (!$category) {
                    throw new \Exception('Category not found');
                }
    
                $link = $category->UsefulLinks()->create([
                    'title' => $data['title'],
                    'url' => $data['url']
                ]);
    
                return $link;
            }

                public function deletecategory($id)
                {
                    $category = CategoryUsedLink::find($id);
                    if (!$category) {
                        throw new \Exception('Category not found');
                    }
                    $category->delete();
                    return true;
                }
            public function deleteLink($id)
          {
                $link = UsefulLink::find($id);
                 if (!$link) {
                 throw new \Exception('Link not found');
                   }
                   $link->delete();
                       return true;
              }

}
