<!-- Import from Question Bank Modal -->
<div class="modal fade" id="importBankModal" tabindex="-1" aria-labelledby="importBankModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="importBankModalLabel">
                    <i class="bi bi-bank2"></i> Import from Question Bank
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Question Type</label>
                        <select class="form-select" id="bankFilterType">
                            <option value="">All Types</option>
                            <option value="multiple_choice">Multiple Choice</option>
                            <option value="multiple_select">Multiple Select</option>
                            <option value="true_false">True/False</option>
                            <option value="short_answer">Short Answer</option>
                            <option value="essay">Essay</option>
                            <option value="file_upload">File Upload</option>
                            <option value="matching">Matching</option>
                            <option value="fill_blank">Fill in the Blank</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" id="bankFilterCategory">
                            <option value="">All Categories</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Difficulty</label>
                        <select class="form-select" id="bankFilterDifficulty">
                            <option value="">All Difficulties</option>
                            <option value="easy">Easy</option>
                            <option value="medium">Medium</option>
                            <option value="hard">Hard</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <input type="text" class="form-control" id="bankFilterSearch" placeholder="Search questions...">
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="applyBankFilters">
                            <i class="bi bi-funnel"></i> Apply Filters
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="clearBankFilters">
                            <i class="bi bi-x-circle"></i> Clear
                        </button>
                    </div>
                    <div>
                        <span id="bankQuestionCount" class="text-muted">0 questions found</span>
                    </div>
                </div>

                <!-- Questions List -->
                <div id="bankQuestionsList" style="max-height: 400px; overflow-y: auto;">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Loading questions from bank...</p>
                    </div>
                </div>

                <!-- Selected Count -->
                <div class="mt-3 p-3 bg-light rounded">
                    <div class="d-flex justify-content-between align-items-center">
                        <span id="selectedCount" class="fw-bold">0 questions selected</span>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="selectAllBank">
                                Select All
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAllBank">
                                Deselect All
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="importSelectedBtn">
                    <i class="bi bi-download"></i> Import Selected
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.bank-question-item {
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 12px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.2s;
}

.bank-question-item:hover {
    background-color: #f8f9fa;
    border-color: #00b5e2;
}

.bank-question-item.selected {
    background-color: #e7f7ff;
    border-color: #00b5e2;
    border-width: 2px;
}

.bank-question-item .question-type-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

.bank-question-item .question-meta {
    font-size: 0.875rem;
    color: #6c757d;
}
</style>
