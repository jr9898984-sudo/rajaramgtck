{{-- Centralized selected company/entity/branch JS exposure --}}
<script>
// Expose selected hierarchy (company/entity/branch) once per page.
// Usage: define $selectedCompanyId / $selectedEntityId / $selectedBranchId in the view before including this partial.
// Backwards compatibility: also defines legacy global variables (selectedCompanyId, selectedEntityId, selectedBranchId).
window.selectedHierarchy = {
  companyId: @json($selectedCompanyId ?? ''),
  entityId: @json($selectedEntityId ?? ''),
  branchId: @json($selectedBranchId ?? '')
};
window.selectedCompanyId = window.selectedHierarchy.companyId;
window.selectedEntityId = window.selectedHierarchy.entityId;
window.selectedBranchId = window.selectedHierarchy.branchId;
</script>
