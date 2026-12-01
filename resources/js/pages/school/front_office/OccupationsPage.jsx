import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function OccupationsPage() {
    return (
        <ErpCrudPage
            title="Occupations Setup"
            subtitle="Manage parent/guardian occupation master list"
            endpoint="/api/school/front-office/setup/occupations"
            columns={[{ key: 'name', label: 'OCCUPATION NAME', render: (r) => <span className="fw-bold">{r.name}</span> }]}
            fields={[{ name: 'name', label: 'OCCUPATION NAME', required: true, col: 'col-12' }]}
        />
    );
}

