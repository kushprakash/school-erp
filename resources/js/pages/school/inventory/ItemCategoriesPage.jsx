import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function ItemCategoriesPage() {
    return (
        <ErpCrudPage
            title="Item Category Master"
            subtitle="Manage inventory item categories"
            endpoint="/api/school/inventory/categories"
            columns={[
                { key: 'name', label: 'CATEGORY NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'description', label: 'DESCRIPTION' },
            ]}
            fields={[
                { name: 'name', label: 'CATEGORY NAME', required: true, col: 'col-12' },
                { name: 'description', label: 'DESCRIPTION', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
