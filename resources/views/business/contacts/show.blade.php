@extends('layouts.business')

@section('title', $contact->name . ' - Prospect Profile')

@section('content')
<!-- Header Bar -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('business.contacts.index') }}" class="btn btn-light btn-sm border">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="fw-bold mb-0 text-dark">{{ $contact->name }}</h4>
            <span class="text-secondary small">{{ $contact->company_name }} &bull; {{ $contact->job_title ?? 'Contact' }}</span>
        </div>
    </div>
    @unless(Auth::user()->isBusinessViewer())
    <div class="d-flex gap-2">
        <form action="{{ route('business.contacts.score', $contact->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-warning btn-sm text-dark fw-semibold shadow-sm">
                <i class="bi bi-magic me-1"></i> Run AI Lead Scoring
            </button>
        </form>
        <a href="{{ route('business.contacts.edit', $contact->id) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
    </div>
    @endunless
</div>

<div class="row g-4">
    <!-- Left Column: Contact Firmographics & Details -->
    <div class="col-lg-4">
        <!-- Identity Card -->
        <div class="card mb-4">
            <div class="card-body p-4 text-center">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-flex mb-3">
                    <i class="bi bi-person-bounding-box fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $contact->name }}</h5>
                <p class="text-secondary small mb-2">{{ $contact->job_title ?? 'Title Unconfirmed' }}</p>

                <div class="mb-3">
                    <span class="badge bg-{{ $contact->status === 'customer' ? 'success' : ($contact->status === 'prospect' ? 'primary' : ($contact->status === 'unsubscribed' ? 'danger' : 'secondary')) }} px-3 py-2 text-capitalize">
                        {{ $contact->status }}
                    </span>
                    @if($contact->is_personal_email)
                        <span class="badge bg-warning-subtle text-warning" title="Personal email address">Personal Domain</span>
                    @endif
                </div>

                <div class="d-flex flex-wrap gap-1 justify-content-center mb-2">
                    @foreach($contact->tags as $t)
                        <span class="badge" style="background-color: {{ $t->color }}; color: #fff;">{{ $t->name }}</span>
                    @endforeach
                </div>
            </div>

            <div class="border-top p-3 bg-light">
                @unless(Auth::user()->isBusinessViewer())
                <div class="small mb-2"><strong>Email:</strong> <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></div>
                <div class="small mb-2"><strong>Phone:</strong> {{ $contact->phone ?? 'Not provided' }}</div>
                @endunless
                <div class="small mb-2"><strong>Company:</strong> {{ $contact->company_name ?? 'N/A' }}</div>
                <div class="small mb-2"><strong>Industry:</strong> {{ $contact->industry ?? 'N/A' }}</div>
                <div class="small mb-2"><strong>Size:</strong> {{ $contact->company_size ?? 'N/A' }}</div>
                <div class="small mb-2"><strong>Location:</strong> {{ $contact->city }}{{ $contact->state ? ', ' . $contact->state : '' }}{{ $contact->country ? ', ' . $contact->country : '' }}</div>
                @if($contact->website)
                    <div class="small mb-2"><strong>Website:</strong> <a href="{{ $contact->website }}" target="_blank">{{ $contact->website }}</a></div>
                @endif
                @unless(Auth::user()->isBusinessViewer())
                @if($contact->linkedin_url)
                    <div class="small mb-2"><strong>LinkedIn:</strong> <a href="{{ $contact->linkedin_url }}" target="_blank">View Profile</a></div>
                @endif
                @if($contact->social_media_url)
                    <div class="small mb-2"><strong>Social Media:</strong> <a href="{{ $contact->social_media_url }}" target="_blank">{{ $contact->social_media_url }}</a></div>
                @endif
                @if($contact->instagram_url)
                    <div class="small mb-2"><strong>Instagram:</strong> <a href="{{ $contact->instagram_url }}" target="_blank">{{ $contact->instagram_url }}</a></div>
                @endif
                @if($contact->facebook_url)
                    <div class="small mb-2"><strong>Facebook:</strong> <a href="{{ $contact->facebook_url }}" target="_blank">{{ $contact->facebook_url }}</a></div>
                @endif
                @if($contact->tiktok_url)
                    <div class="small"><strong>TikTok:</strong> <a href="{{ $contact->tiktok_url }}" target="_blank">{{ $contact->tiktok_url }}</a></div>
                @endif
                @endunless
            </div>
        </div>

        <!-- Follow-up Tasks Card -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-check2-square text-primary me-2"></i>Tasks & Follow-ups</h6>
                <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                    <i class="bi bi-plus"></i> Task
                </button>
            </div>
            <div class="list-group list-group-flush">
                @forelse($contact->tasks as $task)
                    <div class="list-group-item py-2">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <form action="{{ route('business.tasks.toggle', $task->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="checkbox" onchange="this.form.submit()" {{ $task->status === 'completed' ? 'checked' : '' }} class="form-check-input me-2">
                                </form>
                                <span class="{{ $task->status === 'completed' ? 'text-decoration-line-through text-muted' : 'fw-semibold text-dark' }} small">
                                    {{ $task->title }}
                                </span>
                            </div>
                            <span class="badge bg-{{ $task->priority === 'high' ? 'danger' : 'secondary' }}-subtle text-{{ $task->priority === 'high' ? 'danger' : 'secondary' }} small" style="font-size: 0.65rem;">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </div>
                        @if($task->due_date)
                            <div class="text-secondary small ms-4" style="font-size: 0.75rem;">Due: {{ $task->due_date->format('M d, Y') }}</div>
                        @endif
                    </div>
                @empty
                    <div class="list-group-item text-center py-3 text-muted small">No pending tasks.</div>
                @endforelse
            </div>
        </div>

        <!-- Notes Card -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-sticky text-primary me-2"></i>CRM Notes</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('business.contacts.notes.store', $contact->id) }}" method="POST" class="mb-3">
                    @csrf
                    <textarea name="content" class="form-control form-control-sm mb-2" rows="2" placeholder="Add a quick note or conversation update..." required></textarea>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Add Note</button>
                </form>

                <div class="list-group list-group-flush">
                    @forelse($contact->notes as $n)
                        <div class="list-group-item px-0 py-2 border-bottom">
                            <p class="mb-1 text-dark small">{{ $n->content }}</p>
                            <small class="text-muted" style="font-size: 0.7rem;">
                                By {{ $n->author->name ?? 'Admin' }} &bull; {{ $n->created_at->diffForHumans() }}
                            </small>
                        </div>
                    @empty
                        <div class="text-center py-2 text-muted small">No notes logged yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: AI Lead Intelligence & Outreach History -->
    <div class="col-lg-8">
        <!-- Telecaller Call History & Remarks -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-headset text-primary me-2"></i>Telecaller Call Status & Remarks</h6>
                <span class="badge bg-light text-dark border">{{ $contact->callAssignments->count() }} Calls</span>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Telecaller</th>
                            <th>Call Status</th>
                            <th>Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contact->callAssignments as $call)
                            <tr>
                                <td class="small">{{ $call->assigned_date->format('M d, Y') }}</td>
                                <td class="small fw-semibold">{{ $call->telecaller->name ?? 'N/A' }}</td>
                                <td><span class="badge border {{ $call->statusBadgeClass() }}">{{ $call->statusLabel() }}</span></td>
                                <td class="small text-secondary">{{ $call->remark ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted small">No telecaller calls assigned yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- AI Scoring Analysis Card -->
        @if($contact->latestLeadScore)
            @php $score = $contact->latestLeadScore; @endphp
            <div class="card mb-4 border-{{ $score->category === 'Hot' ? 'danger' : ($score->category === 'Warm' ? 'warning' : 'primary') }} shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-magic fs-5 text-warning"></i>
                        <h6 class="fw-bold mb-0">OpenAI Lead Qualification Analysis</h6>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @if($score->category === 'Hot')
                            <span class="badge badge-hot fs-6 px-3 py-1">🔥 Hot Lead (Score: {{ $score->score }}/100)</span>
                        @elseif($score->category === 'Warm')
                            <span class="badge badge-warm fs-6 px-3 py-1">⚡ Warm Lead (Score: {{ $score->score }}/100)</span>
                        @elseif($score->category === 'Medium')
                            <span class="badge badge-medium fs-6 px-3 py-1">💡 Medium Lead (Score: {{ $score->score }}/100)</span>
                        @else
                            <span class="badge badge-low fs-6 px-3 py-1">Low Lead (Score: {{ $score->score }}/100)</span>
                        @endif
                        <a href="{{ route('business.scoring.history', $contact->id) }}" class="btn btn-outline-secondary btn-sm py-1">History</a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Breakdown Sub-scores -->
                    <div class="row g-2 mb-3 text-center">
                        <div class="col-3">
                            <div class="p-2 bg-light rounded border">
                                <span class="text-secondary small d-block" style="font-size: 0.75rem;">Industry Match</span>
                                <span class="fw-bold fs-6 text-dark">{{ $score->industry_match }}%</span>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 bg-light rounded border">
                                <span class="text-secondary small d-block" style="font-size: 0.75rem;">Service Relevance</span>
                                <span class="fw-bold fs-6 text-dark">{{ $score->service_relevance }}%</span>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 bg-light rounded border">
                                <span class="text-secondary small d-block" style="font-size: 0.75rem;">Audience Persona</span>
                                <span class="fw-bold fs-6 text-dark">{{ $score->target_audience_match }}%</span>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 bg-light rounded border">
                                <span class="text-secondary small d-block" style="font-size: 0.75rem;">Size Fit</span>
                                <span class="fw-bold fs-6 text-dark">{{ $score->company_size_match }}%</span>
                            </div>
                        </div>
                    </div>

                    <!-- AI Summary -->
                    <div class="mb-3">
                        <h6 class="small fw-bold text-uppercase text-secondary mb-1">Executive Summary</h6>
                        <p class="text-dark bg-light p-3 rounded border mb-0 small">{{ $score->summary }}</p>
                    </div>

                    <!-- Opportunities & Reasons -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <h6 class="small fw-bold text-uppercase text-success mb-2"><i class="bi bi-graph-up-arrow me-1"></i>Identified Opportunities</h6>
                            <ul class="list-unstyled mb-0 small">
                                @forelse($score->opportunities ?? [] as $opp)
                                    <li class="mb-1 text-dark"><i class="bi bi-check-circle-fill text-success me-2"></i>{{ $opp }}</li>
                                @empty
                                    <li class="text-muted">Standard B2B engagement opportunity.</li>
                                @endforelse
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="small fw-bold text-uppercase text-primary mb-2"><i class="bi bi-shield-check me-1"></i>Key Scoring Reasons</h6>
                            <ul class="list-unstyled mb-0 small">
                                @forelse($score->reasons ?? [] as $rea)
                                    <li class="mb-1 text-dark"><i class="bi bi-dot text-primary fs-5 me-1"></i>{{ $rea }}</li>
                                @empty
                                    <li class="text-muted">Direct industry match and demographic alignment.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <!-- Recommendation -->
                    <div class="alert alert-primary py-2 px-3 mb-2 small">
                        <strong><i class="bi bi-lightbulb-fill text-warning me-1"></i>AI Recommended Approach:</strong>
                        {{ $score->recommendation }}
                    </div>

                    @if(!empty($score->missing_information))
                        <div class="alert alert-light border py-2 px-3 mb-0 small text-secondary">
                            <strong><i class="bi bi-info-circle me-1"></i>Missing Information:</strong>
                            {{ implode(', ', $score->missing_information) }}
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-light py-2 px-3 d-flex justify-content-between align-items-center text-muted small" style="font-size: 0.75rem;">
                    <span>Confidence: {{ $score->confidence }}% &bull; Tokens Used: {{ $score->tokens_used }}</span>
                    <span>Scored on {{ $score->created_at->format('M d, Y H:i') }}</span>
                </div>
            </div>
        @else
            <div class="card mb-4 text-center p-4 bg-light border-dashed">
                <i class="bi bi-magic fs-1 text-warning mb-2"></i>
                <h5 class="fw-bold mb-1">Contact Not Yet Scored by AI</h5>
                <p class="text-secondary small mb-3">
                    Analyze this prospect against your business profile to reveal compatibility scores, identified opportunities, and outreach recommendations.
                </p>
                <div>
                    <form action="{{ route('business.contacts.score', $contact->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary px-4 py-2">
                            <i class="bi bi-magic me-1"></i> Run Instant AI Lead Scoring
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <!-- Outreach & Email Log Timeline -->
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-envelope-paper text-primary me-2"></i>Outreach Sequence History</h6>
                <span class="badge bg-light text-dark border">{{ $contact->emailLogs->count() }} Touches Dispatched</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Step</th>
                            <th>Subject</th>
                            <th>Campaign</th>
                            <th>Status & Events</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contact->emailLogs as $log)
                            <tr>
                                <td><span class="badge bg-secondary">Touch #{{ $log->step_number }}</span></td>
                                <td class="fw-semibold small">{{ $log->subject }}</td>
                                <td><span class="small text-muted">{{ $log->campaign->name ?? 'Direct' }}</span></td>
                                <td>
                                    <span class="badge bg-{{ $log->status === 'sent' || $log->status === 'opened' || $log->status === 'replied' ? 'success' : 'secondary' }} text-capitalize">
                                        {{ $log->status }}
                                    </span>
                                    @if($log->opened_at)
                                        <span class="badge bg-info-subtle text-info ms-1"><i class="bi bi-eye"></i> Opened</span>
                                    @endif
                                    @if($log->clicked_at)
                                        <span class="badge bg-primary-subtle text-primary ms-1"><i class="bi bi-cursor-fill"></i> Clicked</span>
                                    @endif
                                </td>
                                <td class="text-secondary small">{{ $log->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted small">No campaign emails sent to this contact yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add Task -->
<div class="modal fade" id="addTaskModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('business.contacts.tasks.store', $contact->id) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-check2-square text-primary me-2"></i>Add Task for {{ $contact->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Task Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Schedule discovery demo" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Due Date</label>
                    <input type="date" name="due_date" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Priority</label>
                    <select name="priority" class="form-select">
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        <option value="low">Low</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Description</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Task details..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Save Task</button>
            </div>
        </form>
    </div>
</div>
@endsection
