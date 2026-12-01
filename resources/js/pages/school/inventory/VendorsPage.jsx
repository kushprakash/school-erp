import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function VendorsPage() {
    return (
        <ErpCrudPage
            title="Vendor Master"
            subtitle="Manage suppliers and service vendors"
            endpoint="/api/school/inventory/vendors"
            columns={[
                { key: 'name', label: 'VENDOR NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'phone', label: 'PHONE' },
                { key: 'email', label: 'EMAIL' },
                { key: 'address', label: 'ADDRESS' },
            ]}
            fields={[
                { name: 'name', label: 'VENDOR NAME', required: true },
                { name: 'phone', label: 'PHONE' },
                { name: 'email', label: 'EMAIL', type: 'email' },
                { name: 'gst_number', label: 'GST / TAX ID' },
                { name: 'address', label: 'ADDRESS', type: 'textarea', col: 'col-12' },
            ]}
        />
    );
}
