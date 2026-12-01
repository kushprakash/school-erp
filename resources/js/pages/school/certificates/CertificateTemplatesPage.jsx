import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function CertificateTemplatesPage() {
    return (
        <ErpCrudPage
            title="Certificate Template Manager"
            subtitle="Design reusable HTML/text templates for Bonafide, TC, Character & Migration certificates"
            endpoint="/api/school/certificates/templates"
            columns={[
                { key: 'name', label: 'TEMPLATE NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'type', label: 'TYPE', render: (r) => <span className="badge bg-info-subtle text-info">{r.type}</span> },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'name', label: 'TEMPLATE NAME', required: true },
                { name: 'type', label: 'CERTIFICATE TYPE', type: 'select', defaultValue: 'bonafide', options: [{ value: 'bonafide', label: 'Bonafide' }, { value: 'character', label: 'Character' }, { value: 'transfer', label: 'Transfer (TC)' }, { value: 'migration', label: 'Migration' }, { value: 'custom', label: 'Custom' }] },
                { name: 'content', label: 'TEMPLATE CONTENT (Use {{student_name}}, {{admission_no}}, {{class}})', type: 'textarea', rows: 5, required: true, col: 'col-12' },
            ]}
        />
    );
}
