import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function QuestionCategoriesPage() {
    return (
        <ErpCrudPage
            title="Doubt Categories"
            subtitle="Manage categories for Question Desk"
            endpoint="/api/school/lms/question-categories"
            columns={[{ key: 'name', label: 'CATEGORY NAME', render: (r) => <span className="fw-bold">{r.name}</span> }]}
            fields={[{ name: 'name', label: 'CATEGORY NAME', required: true, col: 'col-12' }]}
        />
    );
}

