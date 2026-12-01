import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function ItemsPage() {
    return (
        <ErpCrudPage
            title="Item Master"
            subtitle="Manage inventory items, units, and stock levels"
            endpoint="/api/school/inventory/items"
            columns={[
                { key: 'name', label: 'ITEM NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'category', label: 'CATEGORY', render: (r) => r.category?.name || '—' },
                { key: 'unit', label: 'UNIT' },
                { key: 'quantity', label: 'CURRENT STOCK', render: (r) => <span className="badge bg-info-subtle text-info">{r.quantity ?? 0}</span> },
            ]}
            fields={[
                { name: 'name', label: 'ITEM NAME', required: true },
                { name: 'category_id', label: 'CATEGORY', type: 'select', optionsFrom: 'categories', required: true },
                { name: 'unit', label: 'UNIT (e.g. Pcs, Box, Kg)', defaultValue: 'Pcs' },
                { name: 'quantity', label: 'OPENING STOCK', type: 'number', defaultValue: '0' },
                { name: 'description', label: 'DESCRIPTION', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
