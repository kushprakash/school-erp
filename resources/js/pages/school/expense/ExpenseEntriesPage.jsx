import React from 'react';
import ModuleWorkspace from '../../../components/ModuleWorkspace';

export default function ExpenseEntriesPage() {
    return <ModuleWorkspace moduleSlug="expenses" title="Expense Entries" readOnly={false} />;
}
