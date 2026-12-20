<x-app-layout>
    <x-slot name="header">System Settings & Security</x-slot>
    @php
        $projectStatusText = collect($settings['project_status_labels'])->map(fn($label,$key)=>$key.'|'.$label)->implode("\n");
        $milestoneStatusText = collect($settings['milestone_status_labels'])->map(fn($label,$key)=>$key.'|'.$label)->implode("\n");
        $updateStatusText = collect($settings['update_statuses'])->map(fn($row,$key)=>$key.'|'.$row['label'].'|'.$row['progress'])->implode("\n");
        $smtp = $settings['smtp']; $workflow = $settings['workflow']; $policy = $settings['password_policy']; $document = $settings['document']; $audit = $settings['audit'];
    @endphp
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><h1 class="h4 mb-1">Configuration centre</h1><p class="text-muted mb-0">Manage organization identity, workflow, notifications, storage and security controls.</p></div>
        @can('roles.view')<a class="btn btn-outline-primary" href="{{ route('admin.settings.roles') }}"><i class="bi bi-shield-lock me-1"></i>Roles & Permissions</a>@endcan
    </div>
    @if ($errors->any())<div class="alert alert-danger"><strong>Please review the following:</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12 col-xl-6">
                <section class="card border-0 shadow-sm h-100"><div class="card-header bg-white fw-semibold"><i class="bi bi-building me-2"></i>General & Organization</div><div class="card-body">
                    <label class="form-label">Application / organization name</label><input class="form-control mb-3" name="organization_name" required maxlength="180" value="{{ old('organization_name',$settings['organization_name']) }}">
                    <label class="form-label">Tagline</label><input class="form-control mb-3" name="organization_tagline" value="{{ old('organization_tagline',$settings['organization_tagline']) }}">
                    <div class="row"><div class="col-md-6"><label class="form-label">Timezone</label><select class="form-select mb-3" name="timezone">@foreach(timezone_identifiers_list() as $zone)<option value="{{ $zone }}" @selected(old('timezone',$settings['timezone'])===$zone)>{{ $zone }}</option>@endforeach</select></div><div class="col-md-6"><label class="form-label">Date format</label><select class="form-select mb-3" name="date_format">@foreach(['d M Y'=>'20 Dec 2026','d/m/Y'=>'20/12/2026','m/d/Y'=>'12/20/2026','Y-m-d'=>'2026-12-20','d-m-Y'=>'20-12-2026'] as $format=>$example)<option value="{{ $format }}" @selected(old('date_format',$settings['date_format'])===$format)>{{ $example }}</option>@endforeach</select></div></div>
                    <label class="form-label">Brand logo (PNG/JPG/WEBP, max 2 MB)</label><input class="form-control" type="file" name="logo" accept="image/png,image/jpeg,image/webp">
                    @if($settings['logo_path'] ?? false)<div class="mt-2"><img src="{{ Storage::disk('public')->url($settings['logo_path']) }}" alt="Organization logo" style="max-height:64px;max-width:220px;object-fit:contain"></div>@endif
                </div></section>
            </div>
            <div class="col-12 col-xl-6">
                <section class="card border-0 shadow-sm h-100"><div class="card-header bg-white fw-semibold"><i class="bi bi-diagram-3 me-2"></i>Project & Workflow Configuration</div><div class="card-body">
                    <label class="form-label">Project categories (one per line)</label><textarea class="form-control mb-3" rows="4" name="project_categories_text">{{ old('project_categories_text',implode("\n",$settings['project_categories'])) }}</textarea>
                    <label class="form-label">Project statuses (code|label, one per line)</label><textarea class="form-control font-monospace mb-3" rows="5" name="project_status_labels_text">{{ old('project_status_labels_text',$projectStatusText) }}</textarea>
                    <label class="form-label">Milestone statuses (code|label, one per line)</label><textarea class="form-control font-monospace mb-3" rows="5" name="milestone_status_labels_text">{{ old('milestone_status_labels_text',$milestoneStatusText) }}</textarea>
                    <label class="form-label">Update statuses (code|label|percentage, one per line)</label><textarea class="form-control font-monospace mb-3" rows="5" name="update_statuses_text">{{ old('update_statuses_text',$updateStatusText) }}</textarea>
                    <div class="form-text mb-3">Status codes are fixed to preserve existing records and progress calculations. Labels and update percentages can be customized; Draft remains 0% and Completed remains 100%.</div>
                    @foreach(['allow_reopen'=>'Allow completed updates to be reopened','require_cancellation_reason'=>'Require a reason when cancelling an update','require_director_completion'=>'Require director approval for update completion'] as $key=>$label)<div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="{{ $key }}" value="1" @checked(old($key,$workflow[$key]??false))><label class="form-check-label">{{ $label }}</label></div>@endforeach
                </div></section>
            </div>
            <div class="col-12 col-xl-6">
                <section class="card border-0 shadow-sm h-100"><div class="card-header bg-white fw-semibold"><i class="bi bi-bell me-2"></i>Notifications & Email Templates</div><div class="card-body">
                    @foreach(['updates'=>'Project update workflow','feedback'=>'Director feedback','deadlines'=>'Deadline reminders','extensions'=>'Deadline extensions'] as $key=>$label)<div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="notification_events[{{ $key }}]" value="1" @checked(old('notification_events.'.$key,$settings['notification_events'][$key]??true))><label class="form-check-label">{{ $label }}</label></div>@endforeach
                    <hr><label class="form-label">Default email subject</label><input class="form-control mb-3" name="email_subject" value="{{ old('email_subject',$settings['email_templates']['subject']) }}" required>
                    <label class="form-label">Email footer</label><textarea class="form-control" rows="2" name="email_footer" required>{{ old('email_footer',$settings['email_templates']['footer']) }}</textarea>
                </div></section>
            </div>
            <div class="col-12 col-xl-6">
                <section class="card border-0 shadow-sm h-100"><div class="card-header bg-white fw-semibold"><i class="bi bi-envelope-at me-2"></i>SMTP Configuration</div><div class="card-body">
                    <div class="alert alert-info py-2 small">SMTP credentials are encrypted at rest. Leave the password blank to keep the currently saved password. Configure TLS and verify delivery before production use.</div>
                    <label class="form-label">SMTP host</label><input class="form-control mb-3" name="smtp_host" value="{{ old('smtp_host',$smtp['host']) }}" placeholder="smtp.example.com">
                    <div class="row"><div class="col-4"><label class="form-label">Port</label><input class="form-control mb-3" type="number" name="smtp_port" value="{{ old('smtp_port',$smtp['port']) }}" min="1" max="65535"></div><div class="col-8"><label class="form-label">Encryption</label><select class="form-select mb-3" name="smtp_encryption">@foreach(['tls'=>'TLS','ssl'=>'SSL','none'=>'None'] as $v=>$l)<option value="{{ $v }}" @selected(old('smtp_encryption',$smtp['encryption'])===$v)>{{ $l }}</option>@endforeach</select></div></div>
                    <label class="form-label">SMTP username</label><input class="form-control mb-3" name="smtp_username" value="{{ old('smtp_username',$smtp['username']) }}">
                    <label class="form-label">SMTP password (leave blank to retain saved value)</label><input class="form-control mb-3" type="password" name="smtp_password" autocomplete="new-password">
                    <label class="form-label">From email</label><input class="form-control mb-3" type="email" name="smtp_from_address" value="{{ old('smtp_from_address',$smtp['from_address']) }}">
                    <label class="form-label">From name</label><input class="form-control" name="smtp_from_name" value="{{ old('smtp_from_name',$smtp['from_name']) }}" required>
                </div></section>
            </div>
            <div class="col-12 col-xl-6">
                <section class="card border-0 shadow-sm h-100"><div class="card-header bg-white fw-semibold"><i class="bi bi-file-earmark-lock me-2"></i>Document & Upload Policy</div><div class="card-body">
                    <label class="form-label">Maximum upload size (KB)</label><input class="form-control mb-3" type="number" name="document_max_upload_kb" min="256" max="102400" value="{{ old('document_max_upload_kb',$document['max_upload_kb']) }}">
                    <label class="form-label">Allowed file extensions (comma-separated)</label><input class="form-control" name="document_allowed_mimes" value="{{ old('document_allowed_mimes',$document['allowed_mimes']) }}">
                    <div class="form-text">The effective PHP/web-server upload limits must be at least as large as this application limit.</div>
                </div></section>
            </div>
            <div class="col-12 col-xl-6">
                <section class="card border-0 shadow-sm h-100"><div class="card-header bg-white fw-semibold"><i class="bi bi-shield-check me-2"></i>Security & Audit Policy</div><div class="card-body">
                    <label class="form-label">Minimum password length</label><input class="form-control mb-3" type="number" min="8" max="64" name="password_min" value="{{ old('password_min',$policy['min']) }}">
                    @foreach(['password_letters'=>'Require letters','password_mixed'=>'Require uppercase and lowercase','password_numbers'=>'Require numbers','password_symbols'=>'Require symbols'] as $key=>$label)<div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="{{ $key }}" value="1" @checked(old($key,$policy[str_replace('password_','',$key)]??false))><label class="form-check-label">{{ $label }}</label></div>@endforeach
                    <hr><label class="form-label">Idle session timeout (minutes)</label><input class="form-control mb-3" type="number" min="5" max="1440" name="session_timeout" value="{{ old('session_timeout',$settings['session_timeout']) }}">
                    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="audit_enabled" value="1" @checked(old('audit_enabled',$audit['enabled']))><label class="form-check-label">Enable audit logging</label></div>
                    <label class="form-label mt-2">Audit retention (days; 0 = retain indefinitely)</label><input class="form-control" type="number" min="0" max="3650" name="audit_retention_days" value="{{ old('audit_retention_days',$audit['retention_days']) }}">
                </div></section>
            </div>
        </div>
        @can('settings.manage')<div class="d-flex justify-content-end mt-3"><button class="btn btn-outline-primary me-2" name="action" value="smtp_test"><i class="bi bi-send me-1"></i>Save & test SMTP</button><button class="btn btn-primary px-4" name="action" value="save"><i class="bi bi-check2-circle me-1"></i>Save all settings</button></div>@endcan
    </form>

    @can('backups.manage')
    <section class="card border-0 shadow-sm mt-4"><div class="card-header bg-white fw-semibold"><i class="bi bi-database-check me-2"></i>Backup & Recovery</div><div class="card-body">
        <p class="text-muted">Create protected database and document archives. Backup files are stored outside the public web root and are downloadable only by authorized administrators.</p>
        <div class="d-flex flex-wrap gap-2 mb-3">@foreach(['database'=>'Database backup','documents'=>'Document backup','all'=>'Full backup'] as $type=>$label)<form method="POST" action="{{ route('admin.settings.backup') }}">@csrf<input type="hidden" name="type" value="{{ $type }}"><button class="btn btn-outline-primary btn-sm"><i class="bi bi-cloud-arrow-down me-1"></i>{{ $label }}</button></form>@endforeach</div>
        @if($backupFiles)<div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Backup file</th><th>Modified</th><th>Size</th><th></th></tr></thead><tbody>@foreach($backupFiles as $file)<tr><td class="font-monospace small">{{ $file['name'] }}</td><td>{{ $file['modified'] }}</td><td>{{ number_format($file['size']/1048576,2) }} MB</td><td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.settings.backup.download',$file['name']) }}">Download</a></td></tr>@endforeach</tbody></table></div>@else<p class="mb-0 text-muted small">No backups created yet.</p>@endif
    </div></section>
    @endcan
</x-app-layout>
