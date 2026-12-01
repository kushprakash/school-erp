import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function CastesPage() {
    return (
        <ErpCrudPage
            title="Caste Master"
            subtitle="Manage castes linked to Religion & Category"
            endpoint="/api/school/front-office/setup/castes"
            columns={[
                { key: 'name', label: 'CASTE NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'category', label: 'CATEGORY', render: (r) => <span className="badge bg-light text-dark border">{r.category?.name || '—'}</span> },
                { key: 'religion', label: 'RELIGION', render: (r) => <span className="badge bg-info-subtle text-info">{r.religion?.name || '—'}</span> },
            ]}
            fields={[
                { name: 'religion_id', label: 'RELIGION', type: 'select', optionsFrom: 'religions', required: true },
                { name: 'category_id', label: 'CATEGORY', type: 'select', optionsFrom: 'categories', filterBy: 'religion_id', required: true },
                { name: 'name', label: 'CASTE NAME (e.g. Rajput, Kushwaha, Yadav)', required: true, col: 'col-12' },
            ]}
        />
    );
}
