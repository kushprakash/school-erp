import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function PeriodsPage() {
    return (
        <ErpCrudPage
            title="Period Master"
            subtitle="Configure daily bell schedule and period timings"
            endpoint="/api/school/academic/periods"
            columns={[
                { key: 'name', label: 'PERIOD NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'start_time', label: 'START TIME' },
                { key: 'end_time', label: 'END TIME' },
            ]}
            fields={[
                { name: 'name', label: 'PERIOD NAME (e.g. Period 1)', required: true, col: 'col-12' },
                { name: 'start_time', label: 'START TIME', type: 'time', required: true },
                { name: 'end_time', label: 'END TIME', type: 'time', required: true },
            ]}
        />
    );
}
