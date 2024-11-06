<?php

use App\Models\Tracker;

Class CommanClass{
    public function setTracker($tracker){
        Tracker::create([
            'action' => $action,        // Set the action
            'model' => $module,         // Set the module name
            'record_id' => $insertedId, // Set the ID of the newly created company
            'user_id' => $user_id,      // Set the user ID who performed the action
            'details' => json_encode($details), // Convert details to JSON
            'created_at' => now(),      // Timestamp for when the action was logged
            'updated_at' => now(),      // Timestamp for when the action was logged
        ]);
    }

}
