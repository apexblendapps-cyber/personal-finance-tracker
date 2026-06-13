document.addEventListener('DOMContentLoaded', () => {

    const sidebarItems =
    document.querySelectorAll(
        '#sidebar-items li[data-section]'
    );

    const sections =
    document.querySelectorAll(
        '.page-section'
    );

    sidebarItems.forEach(item => {

        item.addEventListener('click', () => {

            const targetSection =
            item.dataset.section;
            
            sidebarItems.forEach(li => {
                li.classList.remove('active');
            });
            
            sections.forEach(section => {
                section.classList.remove('active-section');
            });
            
            item.classList.add('active');
            
            const target =
            document.getElementById(
                targetSection
            );

            if (target) {
                target.classList.add(
                    'active-section'
                );
            }

        });

    });

});

function showToast(
    message,
    type = 'success'
) {

    const existingToast =
    document.querySelector('.toast');

    if (existingToast) {
        existingToast.remove();
    }
    
    const toast =
    document.createElement('div');

    toast.className = `toast ${type}`;

    toast.innerHTML = `
        <span class="material-symbols-outlined">
            ${
                type === 'success'
                ? 'check_circle'
                : 'error'
            }
        </span>

        <span>${message}</span>
    `;

    document.body.appendChild(toast);
    
    setTimeout(() => {

        toast.remove();

    }, 3000);
}

const confirmBtn =
document.getElementById('confirmBtn');

if (confirmBtn) {

    confirmBtn.addEventListener(
        'click',
        async () => {

            confirmBtn.disabled = true;

            confirmBtn.innerText =
            'Creating Accounts...';

            try {

                const response =
                await fetch(
                    'dashboard_p.php',
                    {
                        method: 'POST',

                        headers: {
                            'Content-Type':
                            'application/json'
                        },

                        body: JSON.stringify({
                            clicked: true
                        })
                    }
                );

                const data =
                await response.json();

                if (
                    data.status === 'success'
                ) {

                    showToast(
                        'Accounts created successfully',
                        'success'
                    );

                    setTimeout(() => {

                        location.reload();

                    }, 1000);

                } else {

                    showToast(
                        data.message,
                        'error'
                    );

                    resetButton();
                }

            } catch (error) {

                console.error(error);

                showToast(
                    'Network error',
                    'error'
                );

                resetButton();
            }

        }
    );
}

function resetButton() {

    if (confirmBtn) {

        confirmBtn.disabled = false;

        confirmBtn.innerText =
        'Initialize My Accounts';
    }
}

const transactionForm =
document.getElementById(
    'transactionForm'
);

if (transactionForm) {

    transactionForm.addEventListener(
        'submit',
        async (e) => {

            e.preventDefault();

            const type =
            document.getElementById(
                'transactionType'
            ).value;

            const fromAccount =
            document.getElementById(
                'fromAccount'
            ).value;

            const toAccount =
            document.getElementById(
                'toAccount'
            ).value;

            const amount =
            document.getElementById(
                'amount'
            ).value;

            const description =
            document.getElementById(
                'description'
            ).value;

            try {

                const response =
                await fetch(
                    'dashboard_p.php',
                    {
                        method: 'POST',

                        headers: {
                            'Content-Type':
                            'application/json'
                        },

                        body: JSON.stringify({

                            action:
                            'add_transaction',

                            type:
                            type,

                            from_account:
                            fromAccount,

                            to_account:
                            toAccount,

                            amount:
                            amount,

                            description:
                            description
                        })
                    }
                );

                const data =
                await response.json();

                if (
                    data.status === 'success'
                ) {

                    showToast(
                        'Transaction added successfully',
                        'success'
                    );

                    transactionForm.reset();

                    setTimeout(() => {

                        location.reload();

                    }, 1000);

                } else {

                    showToast(
                        data.message,
                        'error'
                    );
                }

            } catch (error) {

                console.error(error);

                showToast(
                    'Something went wrong',
                    'error'
                );
            }

        }
    );
}

const transactionType =
document.getElementById(
    'transactionType'
);

const fromAccountSelect =
document.getElementById(
    'fromAccount'
);

const toAccountSelect =
document.getElementById(
    'toAccount'
);

if (
    transactionType &&
    fromAccountSelect &&
    toAccountSelect
) {

    transactionType.addEventListener(
        'change',
        handleAccountFlow
    );

    function handleAccountFlow() {

        const type =
        transactionType.value;
        
        fromAccountSelect.disabled =
        false;

        toAccountSelect.disabled =
        false;

        [...fromAccountSelect.options]
        .forEach(option => {
            option.disabled = false;
        });

        [...toAccountSelect.options]
        .forEach(option => {
            option.disabled = false;
        });
        
        if (type === 'income') {

            [...fromAccountSelect.options]
            .forEach(option => {

                if (
                    option.dataset.name ===
                    'external'
                ) {

                    option.selected = true;
                }
            });

            fromAccountSelect.disabled =
            true;
        }

        else if (
            type === 'expense'
        ) {

            [...toAccountSelect.options]
            .forEach(option => {

                if (
                    option.dataset.name ===
                    'external'
                ) {

                    option.selected = true;
                }
            });

            toAccountSelect.disabled =
            true;
        }

        else if (
            type === 'transfer'
        ) {

            [...fromAccountSelect.options]
            .forEach(option => {

                if (
                    option.dataset.name ===
                    'external'
                ) {

                    option.disabled = true;
                }
            });

            [...toAccountSelect.options]
            .forEach(option => {

                if (
                    option.dataset.name ===
                    'external'
                ) {

                    option.disabled = true;
                }
            });
        }
    }

}