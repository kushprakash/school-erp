import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function AcademicSessionsPage() {
    return (
        <ErpCrudPage
            title="Academic Sessions"
            subtitle="Configure academic years and active session"
            endpoint="/api/school/admin/academic-sessions"
            columns={[
                { key: 'session_name', label: 'SESSION NAME', render: (r) => <span className="fw-bold">{r.session_name}</span> },
                { key: 'start_date', label: 'START DATE' },
                { key: 'end_date', label: 'END DATE' },
                { key: 'branch', label: 'BRANCH', render: (r) => r.branch?.name || 'All Branches' },
                {
                    key: 'is_current',
                    label: 'CURRENT',
                    render: (r) =>
                        r.is_current ? (
                            <span className="badge bg-info-subtle text-info border border-info-subtle">Current Session</span>
                        ) : (
                            <span className="text-muted small">No</span>
                        ),
                },
                {
                    key: 'status',
                    label: 'STATUS',
                    render: (r) => (
                        <span className={`badge ${r.status === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary'}`}>
                            {r.status}
                        </span>
                    ),
                },
            ]}
            fields={[
                { name: 'session_name', label: 'SESSION NAME (e.g. 2026-2027)', required: true },
                { name: 'branch_id', label: 'BRANCH (Optional)', type: 'select', optionsFrom: 'branches' },
                { name: 'start_date', label: 'START DATE', type: 'date', required: true },
                { name: 'end_date', label: 'END DATE', type: 'date', required: true },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
                { name: 'is_current', label: 'Set as Current Active Session', type: 'checkbox' },
            ]}
        />
    );
}
