import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function CasteCategoriesPage() {
    return (
        <ErpCrudPage
            title="Category Master"
            subtitle="Manage social categories (General, OBC, SC, ST) linked to Religions"
            endpoint="/api/school/front-office/setup/categories"
            columns={[
                { key: 'name', label: 'CATEGORY NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'religion', label: 'RELIGION', render: (r) => <span className="badge bg-info-subtle text-info">{r.religion?.name || '—'}</span> },
            ]}
            fields={[
                { name: 'religion_id', label: 'RELIGION', type: 'select', optionsFrom: 'religions', required: true },
                { name: 'name', label: 'CATEGORY NAME (e.g. General, OBC, SC, ST)', required: true },
            ]}
        />
    );
}

