import React from 'react';
import ErpCrudPage from '../../../components/ErpCrudPage';

export default function EmployeesPage() {
    return (
        <ErpCrudPage
            title="Employee Master"
            subtitle="Manage staff profiles, departments, designations, and salaries"
            endpoint="/api/school/hr/employees"
            columns={[
                { key: 'employee_code', label: 'EMP CODE', render: (r) => <span className="fw-bold">{r.employee_code}</span> },
                { key: 'name', label: 'NAME', render: (r) => <span className="fw-semibold">{r.first_name} {r.last_name}</span> },
                { key: 'department', label: 'DEPARTMENT', render: (r) => r.department?.name || '—' },
                { key: 'designation', label: 'DESIGNATION', render: (r) => r.designation?.name || '—' },
                { key: 'phone', label: 'PHONE' },
                { key: 'basic_salary', label: 'SALARY', render: (r) => `₹${r.basic_salary || 0}` },
                { key: 'status', label: 'STATUS', render: (r) => <span className="badge bg-success-subtle text-success">{r.status || 'active'}</span> },
            ]}
            fields={[
                { name: 'first_name', label: 'FIRST NAME', required: true },
                { name: 'last_name', label: 'LAST NAME' },
                { name: 'employee_code', label: 'EMPLOYEE CODE (Auto if blank)' },
                { name: 'department_id', label: 'DEPARTMENT', type: 'select', optionsFrom: 'departments' },
                { name: 'designation_id', label: 'DESIGNATION', type: 'select', optionsFrom: 'designations' },
                { name: 'email', label: 'EMAIL', type: 'email' },
                { name: 'phone', label: 'PHONE' },
                { name: 'joining_date', label: 'JOINING DATE', type: 'date' },
                { name: 'basic_salary', label: 'BASIC SALARY (₹)', type: 'number', step: '0.01' },
                { name: 'status', label: 'STATUS', type: 'select', defaultValue: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
            ]}
        />
    );
}
