import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function PurchasesPage() {
    return (
        <ErpCrudPage
            title="Purchase Entry"
            subtitle="Record inventory purchase orders and invoices"
            endpoint="/api/school/inventory/purchases"
            columns={[
                { key: 'item', label: 'ITEM', render: (r) => <span className="fw-bold">{r.item?.name || `#${r.item_id}`}</span> },
                { key: 'vendor', label: 'VENDOR', render: (r) => r.vendor?.name || '—' },
                { key: 'quantity', label: 'QTY' },
                { key: 'total_amount', label: 'TOTAL', render: (r) => <span className="fw-bold text-success">₹{r.total_amount}</span> },
                { key: 'purchase_date', label: 'DATE' },
            ]}
            fields={[
                { name: 'item_id', label: 'ITEM', type: 'select', optionsFrom: 'items_list', required: true },
                { name: 'vendor_id', label: 'VENDOR', type: 'select', optionsFrom: 'vendors' },
                { name: 'quantity', label: 'QUANTITY', type: 'number', required: true },
                { name: 'unit_price', label: 'UNIT PRICE (₹)', type: 'number', step: '0.01' },
                { name: 'total_amount', label: 'TOTAL AMOUNT (₹)', type: 'number', step: '0.01', required: true },
                { name: 'purchase_date', label: 'PURCHASE DATE', type: 'date', required: true },
            ]}
        />
    );
}
