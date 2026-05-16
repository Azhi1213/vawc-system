<?php
// File: database/seeders/IncidentSeeder.php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Incident;
use App\Models\Notification;
use App\Models\ActivityLog;
use Illuminate\Database\Seeder;

class IncidentSeeder extends Seeder
{
    public function run()
    {
        $residents = User::where('role', 'resident')->get();
        $officials = User::where('role', 'barangay_official')->get();

        if ($residents->isEmpty() || $officials->isEmpty()) {
            $this->command->info('No residents or officials found. Skipping incident seeder.');
            return;
        }

        $incidentTypes = [
            'Physical Violence',
            'Sexual Violence', 
            'Psychological Violence',
            'Economic Abuse',
            'Child Abuse',
            'Stalking/Harassment',
            'Threats'
        ];

        $statuses = ['pending', 'in_review', 'resolved', 'referred'];
        
        $sampleIncidents = [
            [
                'incident_type' => 'Physical Violence',
                'description' => 'Victim reported being physically assaulted by spouse during a domestic dispute. Sustained minor injuries including bruising on arms and face. Immediate medical attention was sought at the local health center.',
                'location' => 'Residential area, Block 1 Lot 5, Barangay San Antonio',
                'status' => 'resolved'
            ],
            [
                'incident_type' => 'Child Abuse',
                'description' => 'Report of child neglect and verbal abuse. Child shows signs of malnutrition and fear towards guardian. Neighbors reported frequent shouting and inappropriate discipline methods.',
                'location' => 'Block 2 Lot 10, Barangay San Antonio',
                'status' => 'in_review'
            ],
            [
                'incident_type' => 'Psychological Violence',
                'description' => 'Ongoing emotional and psychological abuse including threats, intimidation, and isolation from family and friends. Victim reports severe anxiety and depression as a result.',
                'location' => 'Block 3 Lot 15, Barangay San Antonio',
                'status' => 'referred'
            ],
            [
                'incident_type' => 'Economic Abuse',
                'description' => 'Partner controls all financial resources, prevents victim from working, and uses economic dependency as a tool for control. Victim has no access to personal funds or bank accounts.',
                'location' => 'Block 4 Lot 20, Barangay San Antonio',
                'status' => 'in_review'
            ],
            [
                'incident_type' => 'Stalking/Harassment',
                'description' => 'Ex-partner continues to follow, call repeatedly, and show up at workplace despite being told to stop. Victim feels unsafe and has documented multiple instances of unwanted contact.',
                'location' => 'Various locations around Barangay San Antonio',
                'status' => 'pending'
            ],
            [
                'incident_type' => 'Sexual Violence',
                'description' => 'Report of sexual assault. Victim has received medical care and psychological support. Case requires sensitive handling and referral to appropriate agencies.',
                'location' => 'Confidential location within barangay jurisdiction',
                'status' => 'referred'
            ],
            [
                'incident_type' => 'Threats',
                'description' => 'Received verbal and written threats of violence from neighbor following property dispute. Threats escalated to include family members. Police report has been filed.',
                'location' => 'Block 5 Lot 25, Barangay San Antonio',
                'status' => 'in_review'
            ]
        ];

        foreach ($sampleIncidents as $index => $incidentData) {
            $resident = $residents->skip($index % $residents->count())->first();
            $official = $officials->random();

            $incident = Incident::create([
                'user_id' => $resident->id,
                'incident_type' => $incidentData['incident_type'],
                'description' => $incidentData['description'],
                'location' => $incidentData['location'],
                'incident_date' => now()->subDays(rand(1, 30))->subHours(rand(1, 23)),
                'status' => $incidentData['status'],
                'assigned_to' => $incidentData['status'] !== 'pending' ? $official->id : null,
                'status_notes' => $this->getStatusNotes($incidentData['status']),
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(0, 5)),
            ]);

            // Create notifications for each incident
            $this->createNotificationsForIncident($incident);

            // Create activity log
            ActivityLog::create([
                'user_id' => $resident->id,
                'action' => 'Incident report created',
                'model_type' => Incident::class,
                'model_id' => $incident->id,
                'changes' => [
                    'incident_type' => $incident->incident_type,
                    'status' => $incident->status
                ],
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (compatible; VAWC System Seeder)',
                'created_at' => $incident->created_at,
            ]);

            if ($incident->status !== 'pending') {
                ActivityLog::create([
                    'user_id' => $official->id,
                    'action' => 'Incident status updated to ' . $incident->status,
                    'model_type' => Incident::class,
                    'model_id' => $incident->id,
                    'changes' => [
                        'old_status' => 'pending',
                        'new_status' => $incident->status,
                        'assigned_to' => $official->id
                    ],
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'Mozilla/5.0 (compatible; VAWC System Seeder)',
                    'created_at' => $incident->updated_at,
                ]);
            }
        }

        // Create additional random incidents for testing
        for ($i = 0; $i < 15; $i++) {
            $resident = $residents->random();
            $official = $officials->random();
            $status = $statuses[array_rand($statuses)];
            $incidentType = $incidentTypes[array_rand($incidentTypes)];

            $incident = Incident::create([
                'user_id' => $resident->id,
                'incident_type' => $incidentType,
                'description' => $this->generateRandomDescription($incidentType),
                'location' => $this->generateRandomLocation(),
                'incident_date' => now()->subDays(rand(1, 60))->subHours(rand(1, 23)),
                'status' => $status,
                'assigned_to' => $status !== 'pending' ? $official->id : null,
                'status_notes' => $this->getStatusNotes($status),
                'created_at' => now()->subDays(rand(1, 60)),
                'updated_at' => now()->subDays(rand(0, 10)),
            ]);

            $this->createNotificationsForIncident($incident);
        }

        $this->command->info('Created ' . (count($sampleIncidents) + 15) . ' sample incidents');
    }

    private function createNotificationsForIncident($incident)
    {
        // Notification for reporter
        Notification::create([
            'user_id' => $incident->user_id,
            'title' => 'Incident Report Received',
            'message' => 'Your incident report has been successfully submitted and is being reviewed by our team.',
            'type' => 'success',
            'is_read' => rand(0, 1),
            'read_at' => rand(0, 1) ? now()->subDays(rand(1, 5)) : null,
            'created_at' => $incident->created_at,
        ]);

        // Status update notifications
        if ($incident->status !== 'pending') {
            Notification::create([
                'user_id' => $incident->user_id,
                'title' => 'Case Status Updated',
                'message' => 'Your case status has been updated to: ' . ucfirst(str_replace('_', ' ', $incident->status)),
                'type' => 'info',
                'is_read' => rand(0, 1),
                'read_at' => rand(0, 1) ? now()->subDays(rand(1, 3)) : null,
                'created_at' => $incident->updated_at,
            ]);
        }

        // Notification for officials about new cases
        $officials = User::where('role', 'barangay_official')->get();
        foreach ($officials->take(2) as $official) {
            Notification::create([
                'user_id' => $official->id,
                'title' => 'New Incident Report',
                'message' => 'A new ' . strtolower($incident->incident_type) . ' case has been reported and requires attention.',
                'type' => 'info',
                'is_read' => rand(0, 1),
                'read_at' => rand(0, 1) ? now()->subDays(rand(1, 2)) : null,
                'created_at' => $incident->created_at->addMinutes(5),
            ]);
        }
    }

    private function getStatusNotes($status)
    {
        $notes = [
            'pending' => null,
            'in_review' => 'Case is currently under investigation. Gathering additional information and interviewing involved parties.',
            'resolved' => 'Case has been resolved through mediation and counseling. Follow-up scheduled for next month.',
            'referred' => 'Case has been referred to appropriate agencies for specialized intervention and support services.'
        ];

        return $notes[$status] ?? null;
    }

    private function generateRandomDescription($type)
    {
        $descriptions = [
            'Physical Violence' => [
                'Report of domestic violence involving physical assault. Medical attention was sought.',
                'Incident of physical abuse reported by victim. Visible injuries documented.',
                'Physical altercation resulted in injuries requiring medical care.',
            ],
            'Sexual Violence' => [
                'Report of sexual assault requiring immediate intervention and support.',
                'Sexual abuse case requiring sensitive handling and professional support.',
                'Incident of sexual violence reported. Victim receiving appropriate care.',
            ],
            'Psychological Violence' => [
                'Ongoing emotional abuse and psychological manipulation reported.',
                'Victim experiencing severe emotional distress due to psychological abuse.',
                'Pattern of intimidation and emotional control documented.',
            ],
            'Economic Abuse' => [
                'Financial control and economic dependency being used as abuse tactic.',
                'Victim prevented from accessing personal finances and economic resources.',
                'Economic abuse involving control of all financial decisions and resources.',
            ],
            'Child Abuse' => [
                'Child welfare concern reported. Investigation and assessment needed.',
                'Signs of child abuse and neglect observed. Immediate intervention required.',
                'Child protection case requiring assessment and support services.',
            ],
            'Stalking/Harassment' => [
                'Persistent unwanted contact and following behavior reported.',
                'Harassment and stalking behavior causing fear and distress.',
                'Pattern of stalking behavior documented over extended period.',
            ],
            'Threats' => [
                'Verbal threats of violence made against victim and family.',
                'Written and verbal threats escalating in frequency and severity.',
                'Threatening behavior creating fear for personal safety.',
            ]
        ];

        $typeDescriptions = $descriptions[$type] ?? ['General incident requiring attention and investigation.'];
        return $typeDescriptions[array_rand($typeDescriptions)];
    }

    private function generateRandomLocation()
    {
        $blocks = ['Block 1', 'Block 2', 'Block 3', 'Block 4', 'Block 5', 'Block 6'];
        $lots = range(1, 30);
        
        $block = $blocks[array_rand($blocks)];
        $lot = $lots[array_rand($lots)];
        
        return "{$block} Lot {$lot}, Barangay San Antonio, Manila";
    }
}