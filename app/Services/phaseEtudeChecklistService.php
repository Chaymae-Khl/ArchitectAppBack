<?php

namespace App\Services;

use App\Models\phaseEtudeChecklist;
use Illuminate\Support\Collection;
use App\Interfaces\phaseEtudeChecklistInterface;

class phaseEtudeChecklistService implements phaseEtudeChecklistInterface
{
    
    public function getAll()
    {
        return phaseEtudeChecklist::all();
    }

  

    public function create(array $data)
{
    $records = [];
    foreach ($data as $item) {
        $records[] = phaseEtudeChecklist::create($item);
    }
    return $records;
    }
public function update($id, array $data)
{
  $element = phaseEtudeChecklist::findOrFail($id);
    $element->update($data);
    
    return $element;
    }

  

    public function delete($id)
    {
        $element = phaseEtudeChecklist::find($id);
        return $element ? $element->delete() : false;
    }
}
