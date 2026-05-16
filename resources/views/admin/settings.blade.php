@extends('layouts.app')

@section('title', 'System Settings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">System Settings</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="row">
                            <div class="col-md-6">
                                <h4>System Configuration</h4>
                                
                                <div class="form-group">
                                    <label for="system_name">System Name</label>
                                    <input type="text" class="form-control" id="system_name" name="system_name" 
                                           value="{{ old('system_name', $settings['system_name'] ?? 'VAWC Reporting System') }}">
                                </div>

                                <div class="form-group">
                                    <label for="admin_email">Admin Email</label>
                                    <input type="email" class="form-control" id="admin_email" name="admin_email" 
                                           value="{{ old('admin_email', $settings['admin_email'] ?? 'admin@vawc.local') }}">
                                </div>

                                <div class="form-group">
                                    <label for="items_per_page">Items Per Page</label>
                                    <select class="form-control" id="items_per_page" name="items_per_page">
                                        <option value="10" {{ ($settings['items_per_page'] ?? 15) == 10 ? 'selected' : '' }}>10</option>
                                        <option value="15" {{ ($settings['items_per_page'] ?? 15) == 15 ? 'selected' : '' }}>15</option>
                                        <option value="20" {{ ($settings['items_per_page'] ?? 15) == 20 ? 'selected' : '' }}>20</option>
                                        <option value="50" {{ ($settings['items_per_page'] ?? 15) == 50 ? 'selected' : '' }}>50</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h4>Notification Settings</h4>
                                
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="email_notifications" name="email_notifications" 
                                               {{ ($settings['email_notifications'] ?? true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="email_notifications">Enable Email Notifications</label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="sms_notifications" name="sms_notifications" 
                                               {{ ($settings['sms_notifications'] ?? false) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="sms_notifications">Enable SMS Notifications</label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="notification_email">Notification Email</label>
                                    <input type="email" class="form-control" id="notification_email" name="notification_email" 
                                           value="{{ old('notification_email', $settings['notification_email'] ?? 'notifications@vawc.local') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h4>System Maintenance</h4>
                                
                                <div class="form-group">
                                    <label for="maintenance_mode">Maintenance Mode</label>
                                    <select class="form-control" id="maintenance_mode" name="maintenance_mode">
                                        <option value="0" {{ ($settings['maintenance_mode'] ?? false) ? '' : 'selected' }}>Disabled</option>
                                        <option value="1" {{ ($settings['maintenance_mode'] ?? false) ? 'selected' : '' }}>Enabled</option>
                                    </select>
                                    <small class="form-text text-muted">When enabled, only administrators can access the system.</small>
                                </div>

                                <div class="form-group">
                                    <label for="maintenance_message">Maintenance Message</label>
                                    <textarea class="form-control" id="maintenance_message" name="maintenance_message" rows="3">{{ old('maintenance_message', $settings['maintenance_message'] ?? 'System is under maintenance. Please check back later.') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">Save Settings</button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Add any JavaScript needed for the settings page
    document.addEventListener('DOMContentLoaded', function() {
        // Example: Toggle maintenance message field based on maintenance mode
        const maintenanceMode = document.getElementById('maintenance_mode');
        const maintenanceMessage = document.getElementById('maintenance_message');
        
        function toggleMaintenanceMessage() {
            maintenanceMessage.disabled = maintenanceMode.value === '0';
        }
        
        maintenanceMode.addEventListener('change', toggleMaintenanceMessage);
        toggleMaintenanceMessage(); // Initial call
    });
</script>
@endsection