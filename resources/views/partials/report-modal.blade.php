{{-- "Report this question" dialog, opened by any [data-report="{questionId}"] button (see app.js). --}}
<div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="reportForm" data-no-loading>
                <div class="modal-header">
                    <h2 class="modal-title" id="reportModalTitle">Report this question</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex flex-column gap-2">
                    <p class="small text-slate-500 mb-1">What's wrong with it? Our team reviews every report.</p>
                    @foreach (\App\Models\QuestionReport::REASONS as $value => $label)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="reason" id="reason-{{ $value }}" value="{{ $value }}" required @checked($loop->first)>
                            <label class="form-check-label small" for="reason-{{ $value }}">{{ $label }}</label>
                        </div>
                    @endforeach
                    <label class="form-label small mt-2 mb-1" for="reportDetails">Details <span class="text-slate-400 fw-normal">(optional)</span></label>
                    <textarea class="form-control" id="reportDetails" name="details" rows="3" maxlength="1000" placeholder="e.g. The correct answer should be B because…"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline btn-md" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-md">Send Report</button>
                </div>
            </form>
        </div>
    </div>
</div>
