<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident; // Adjust based on your model name
use App\Models\User;
use Carbon\Carbon;

class WelcomeController extends Controller
{
    public function index()
    {
        // Get statistics from your database
        $stats = [
            'cases_handled' => Incident::count(), // Total incidents/cases
            'hours_support' => 24, // This remains constant or calculate based on your logic
            'success_rate' => $this->calculateSuccessRate(), // Calculate success rate
            'partner_agencies' => $this->getPartnerAgenciesCount(), // Count partner agencies
        ];

        return view('welcome', compact('stats'));
    }

    private function calculateSuccessRate()
    {
        // Example: Calculate based on resolved cases
        $totalCases = Incident::count();
        
        if ($totalCases == 0) {
            return 0;
        }

        // Adjust status values based on your database
        $resolvedCases = Incident::whereIn('status', ['resolved', 'closed', 'completed'])->count();
        
        $successRate = ($resolvedCases / $totalCases) * 100;
        
        return round($successRate);
    }

    private function getPartnerAgenciesCount()
    {
        // Option 1: If you have a partner_agencies table
        // return PartnerAgency::count();
        
        // Option 2: If you track agencies through referrals
        // return Incident::distinct('referred_agency')->count('referred_agency');
        
        // Option 3: Static count (update manually)
        return 50;
    }
}