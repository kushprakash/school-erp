import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function StockInPage() {
    return (
        <ErpCrudPage
            title="Stock In"
            subtitle="Record incoming stock additions"
            endpoint="/api/school/inventory/stock-in"
            columns={[
                { key: 'item', label: 'ITEM', render: (r) => <span className="fw-bold">{r.item?.name || `#${r.item_id}`}</span> },
                { key: 'quantity', label: 'QTY ADDED', render: (r) => <span className="badge bg-success-subtle text-success">+{r.quantity}</span> },
                { key: 'date', label: 'DATE' },
                { key: 'remarks', label: 'REMARKS' },
            ]}
            fields={[
                { name: 'item_id', label: 'ITEM', type: 'select', optionsFrom: 'items_list', required: true },
                { name: 'quantity', label: 'QUANTITY', type: 'number', required: true },
                { name: 'date', label: 'DATE', type: 'date', required: true },
                { name: 'remarks', label: 'REMARKS', col: 'col-12' },
            ]}
        />
    );
}

