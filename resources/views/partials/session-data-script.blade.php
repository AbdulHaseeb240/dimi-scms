<script>
    window.AppRoutes = {
        clients: "{{ route(name: 'clients') }}",
        clientDepartments: "{{ route('client.departments') }}",
        hierLevels: "{{ route('hier.levels') }}",
        orgHierDetail: "{{ route('org.hier.detail') }}",
        searchHierarchy: "{{ route('search.hierarchy') }}",
    };

    const sessionClientId = "{{ session('user_role_levels.client_id') }}";
    const sessionHierarchyLevelId = "{{ session('user_role_levels.org_hier_level_id') }}";
    const sessionDepartmentId = "{{ session('user_role_levels.user_dept_id') }}";
    window.hierarchyDetails = isset($hierarchyDetails) ? json_encode($hierarchyDetails) : json_encode([]);
</script>