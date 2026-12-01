import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function MessageTemplatesPage() {
    return (
        <ErpCrudPage
            title="Message Templates"
            subtitle="Manage reusable SMS, WhatsApp, Email, and Push templates"
            endpoint="/api/school/messages/templates"
            columns={[
                { key: 'name', label: 'TEMPLATE NAME', render: (r) => <span className="fw-bold">{r.name}</span> },
                { key: 'type', label: 'CHANNEL', render: (r) => <span className="badge bg-info-subtle text-info">{r.type || 'sms'}</span> },
                { key: 'content', label: 'CONTENT' },
            ]}
            fields={[
                { name: 'name', label: 'TEMPLATE NAME', required: true },
                { name: 'type', label: 'CHANNEL TYPE', type: 'select', defaultValue: 'sms', options: [{ value: 'sms', label: 'SMS' }, { value: 'whatsapp', label: 'WhatsApp' }, { value: 'email', label: 'Email' }, { value: 'push', label: 'Push Notification' }] },
                { name: 'content', label: 'MESSAGE CONTENT', type: 'textarea', rows: 4, required: true, col: 'col-12' },
            ]}
        />
    );
}
