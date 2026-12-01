import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function HostelBlocksPage() {
    return (
        <ErpCrudPage
            title="Hostel Block Master"
            subtitle="Manage wings and blocks inside hostel buildings"
            endpoint="/api/school/hostel/blocks"
            columns={[
                { key: 'name', label: 'BLOCK NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'hostel', label: 'HOSTEL', render: (r) => r.hostel?.name || `#${r.hostel_id}` },
            ]}
            fields={[
                { name: 'hostel_id', label: 'HOSTEL', type: 'select', optionsFrom: 'hostels', required: true },
                { name: 'name', label: 'BLOCK NAME', required: true },
            ]}
        />
    );
}

