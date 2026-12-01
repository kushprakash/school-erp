import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function VideoCategoriesPage() {
    return (
        <ErpCrudPage
            title="Video Categories"
            subtitle="Organize recorded video classes by category"
            endpoint="/api/school/lms/video/categories"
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
