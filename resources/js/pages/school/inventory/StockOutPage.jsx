import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function StockOutPage() {
    return (
        <ErpCrudPage
            title="Stock Out"
            subtitle="Record stock issues and consumption"
            endpoint="/api/school/inventory/stock-out"
            columns={[
                { key: 'item', label: 'ITEM', render: (r) => <span className="fw-bold">{r.item?.name || `#${r.item_id}`}</span> },
                { key: 'quantity', label: 'QTY ISSUED', render: (r) => <span className="badge bg-danger-subtle text-danger">-{r.quantity}</span> },
                { key: 'issued_to', label: 'ISSUED TO' },
                { key: 'date', label: 'DATE' },
            ]}
            fields={[
                { name: 'item_id', label: 'ITEM', type: 'select', optionsFrom: 'items_list', required: true },
                { name: 'quantity', label: 'QUANTITY', type: 'number', required: true },
                { name: 'issued_to', label: 'ISSUED TO (Dept / Person)', required: true },
                { name: 'date', label: 'DATE', type: 'date', required: true },
                { name: 'remarks', label: 'REMARKS', col: 'col-12' },
            ]}
        />
    );
}

