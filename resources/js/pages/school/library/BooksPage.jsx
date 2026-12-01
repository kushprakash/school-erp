import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function BooksPage() {
    return (
        <ErpCrudPage
            title="Book Master"
            subtitle="Manage library catalog, ISBN, authors, and quantities"
            endpoint="/api/school/library/books"
            columns={[
                { key: 'title', label: 'BOOK TITLE', render: (r) => <span className="fw-bold">{r.title}</span> },
                { key: 'author', label: 'AUTHOR' },
                { key: 'isbn', label: 'ISBN' },
                { key: 'subject', label: 'SUBJECT' },
                { key: 'quantity', label: 'COPIES', render: (r) => <span className="badge bg-info-subtle text-info">{r.quantity ?? 1}</span> },
            ]}
            fields={[
                { name: 'title', label: 'BOOK TITLE', required: true },
                { name: 'author', label: 'AUTHOR' },
                { name: 'isbn', label: 'ISBN' },
                { name: 'publisher', label: 'PUBLISHER' },
                { name: 'subject', label: 'SUBJECT' },
                { name: 'quantity', label: 'TOTAL COPIES', type: 'number', defaultValue: '1' },
                { name: 'rack_no', label: 'RACK / SHELF NO' },
            ]}
        />
    );
}
