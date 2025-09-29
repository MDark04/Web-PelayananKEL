document.addEventListener('DOMContentLoaded', function() {
    const dataForm = document.getElementById('dataForm');
    const formGrid = document.querySelector('.form-grid');
    const categoryTitle = document.getElementById('categoryTitle');
    const dataTable = document.getElementById('dataTable');
    const tableHead = dataTable.querySelector('thead');
    const tableBody = dataTable.querySelector('tbody');
    const searchInput = document.getElementById('searchInput');
    const submitBtn = document.getElementById('submitBtn');
    const dataIdInput = document.getElementById('dataId');
    const dataCategoryInput = document.getElementById('dataCategory');
    const navLinks = document.querySelectorAll('.sidebar a');

    let activeCategory = 'kelembagaan';

    const schemas = {
        kelembagaan: {
            title: 'Kelembagaan',
            fields: [
                { name: 'id_rw', label: 'RW', type: 'select', options: Array.from({length: 8}, (_, i) => `RW.00${i+1}`)},
                { name: 'jumlah_rt', label: 'Jumlah RT', type: 'number' },
                { name: 'pengurus_harian_rw', label: 'Pengurus Harian RW', type: 'number' },
                { name: 'seksi_rw', label: 'Jumlah Seksi RW', type: 'number' }
            ],
            headers: ['RW', 'Jumlah RT', 'Pengurus Harian RW', 'Jumlah Seksi RW', 'Aksi'],
            dataKeys: ['id_rw', 'jumlah_rt', 'pengurus_harian_rw', 'seksi_rw']
        },
        sumber_daya_manusia: {
            title: 'Sumber Daya Manusia',
            fields: [
                { name: 'id_rw', label: 'RW', type: 'select', options: Array.from({length: 8}, (_, i) => `RW.00${i+1}`)},
                { name: 'penduduk_laki_laki', label: 'Penduduk Laki-laki', type: 'number' },
                { name: 'penduduk_perempuan', label: 'Penduduk Perempuan', type: 'number' },
                { name: 'total_kepala_keluarga', label: 'Total KK', type: 'number' }
            ],
            headers: ['RW', 'Laki-laki', 'Perempuan', 'Total KK', 'Aksi'],
            dataKeys: ['id_rw', 'penduduk_laki_laki', 'penduduk_perempuan', 'total_kepala_keluarga']
        },
        sumber_daya_alam: {
            title: 'Sumber Daya Alam',
            fields: [
                { name: 'id_rw', label: 'RW', type: 'select', options: Array.from({length: 8}, (_, i) => `RW.00${i+1}`)},
                { name: 'luas_pemukiman_ha', label: 'Luas Pemukiman (Ha)', type: 'number', step: '0.01' },
                { name: 'luas_pertanian_ha', label: 'Luas Pertanian (Ha)', type: 'number', step: '0.01' },
                { name: 'jumlah_sumur_resapan', label: 'Jumlah Sumur Resapan', type: 'number' }
            ],
            headers: ['RW', 'Luas Pemukiman', 'Luas Pertanian', 'Jml. Sumur Resapan', 'Aksi'],
            dataKeys: ['id_rw', 'luas_pemukiman_ha', 'luas_pertanian_ha', 'jumlah_sumur_resapan']
        },
        prasarana_sarana: {
            title: 'Prasarana & Sarana',
            fields: [
                { name: 'id_rw', label: 'RW', type: 'select', options: Array.from({length: 8}, (_, i) => `RW.00${i+1}`)},
                { name: 'jalan_aspal_meter', label: 'Jalan Aspal (meter)', type: 'number' },
                { name: 'jumlah_masjid_mushola', label: 'Jml. Masjid/Mushola', type: 'number' },
                { name: 'jumlah_pos_kamling', label: 'Jml. Pos Kamling', type: 'number' }
            ],
            headers: ['RW', 'Jalan Aspal', 'Jml. Masjid/Mushola', 'Jml. Pos Kamling', 'Aksi'],
            dataKeys: ['id_rw', 'jalan_aspal_meter', 'jumlah_masjid_mushola', 'jumlah_pos_kamling']
        }
    };

    function renderForm(category) {
        formGrid.innerHTML = '';
        const schema = schemas[category];
        if (!schema) return;

        schema.fields.forEach(field => {
            const group = document.createElement('div');
            group.classList.add('input-group');
            const label = document.createElement('label');
            label.htmlFor = field.name;
            label.textContent = field.label;

            let inputElement;
            if (field.type === 'select') {
                inputElement = document.createElement('select');
                inputElement.name = field.name;
                inputElement.id = field.name;
                inputElement.required = true;
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = '-- Pilih RW --';
                inputElement.appendChild(placeholder);
                field.options.forEach((option, index) => {
                    const opt = document.createElement('option');
                    opt.value = index + 1;
                    opt.textContent = option;
                    inputElement.appendChild(opt);
                });
            } else {
                inputElement = document.createElement('input');
                inputElement.type = field.type;
                inputElement.name = field.name;
                inputElement.id = field.name;
                inputElement.required = true;
                if (field.step) {
                    inputElement.step = field.step;
                }
            }
            group.appendChild(label);
            group.appendChild(inputElement);
            formGrid.appendChild(group);
        });
    }

    function renderTableHeaders(category) {
        tableHead.innerHTML = '';
        const schema = schemas[category];
        if (!schema) return;

        const row = document.createElement('tr');
        schema.headers.forEach(header => {
            const th = document.createElement('th');
            th.textContent = header;
            row.appendChild(th);
        });
        tableHead.appendChild(row);
    }

    function renderTableData(data, category) {
        tableBody.innerHTML = '';
        const schema = schemas[category];
        data.forEach(item => {
            const row = document.createElement('tr');
            
            // Mengisi sel tabel berdasarkan dataKeys
            schema.dataKeys.forEach(key => {
                const cell = document.createElement('td');
                if (key === 'id_rw') {
                    cell.textContent = `RW.00${item[key]}`;
                } else {
                    cell.textContent = item[key] !== null ? item[key] : '-';
                }
                row.appendChild(cell);
            });

            const actionCell = document.createElement('td');
            actionCell.innerHTML = `
                <button class="btn btn-info edit-btn" data-id="${item.id_rw}">Ubah</button>
                <button class="btn btn-danger delete-btn" data-id="${item.id_rw}">Hapus</button>
            `;
            row.appendChild(actionCell);
            tableBody.appendChild(row);
        });
    }

    function loadData(query = '') {
        const url = `process.php?category=${activeCategory}&aksi=baca&q=${encodeURIComponent(query)}`;
        fetch(url)
            .then(response => response.json())
            .then(data => {
                renderTableData(data, activeCategory);
            })
            .catch(error => console.error('Error fetching data:', error));
    }

    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            navLinks.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
            activeCategory = link.dataset.category;
            categoryTitle.textContent = schemas[activeCategory].title;
            dataCategoryInput.value = activeCategory;
            renderForm(activeCategory);
            renderTableHeaders(activeCategory);
            loadData();
            dataForm.reset();
            submitBtn.textContent = 'Tambah Data';
            document.getElementById('aksi').value = 'tambah';
            dataIdInput.value = '';
        });
    });

    dataForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(dataForm);
        formData.append('category', activeCategory);

        fetch('process.php', {
            method: 'POST',
            body: new URLSearchParams(formData)
        })
        .then(response => response.json())
        .then(result => {
            alert(result.message);
            if (result.status === 'success') {
                dataForm.reset();
                submitBtn.textContent = 'Tambah Data';
                document.getElementById('aksi').value = 'tambah';
                dataIdInput.value = '';
                loadData();
            }
        })
        .catch(error => console.error('Error submitting form:', error));
    });

    tableBody.addEventListener('click', (e) => {
        const id = e.target.dataset.id;
        if (e.target.classList.contains('edit-btn')) {
            fetch(`process.php?category=${activeCategory}&aksi=baca&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    const item = data[0];
                    if (item) {
                        const schema = schemas[activeCategory];
                        schema.fields.forEach(field => {
                            const input = document.getElementById(field.name);
                            if (input) {
                                input.value = item[field.name];
                            }
                        });
                        dataIdInput.value = id;
                        document.getElementById('aksi').value = 'ubah';
                        submitBtn.textContent = 'Ubah Data';
                    }
                })
                .catch(error => console.error('Error fetching data for edit:', error));

        } else if (e.target.classList.contains('delete-btn')) {
            if (confirm('Yakin ingin menghapus data ini?')) {
                fetch(`process.php?category=${activeCategory}&aksi=hapus&id=${id}`)
                    .then(response => response.json())
                    .then(result => {
                        alert(result.message);
                        if (result.status === 'success') {
                            loadData();
                        }
                    })
                    .catch(error => console.error('Error deleting data:', error));
            }
        }
    });

    searchInput.addEventListener('input', () => {
        const query = searchInput.value;
        loadData(query);
    });

    renderForm(activeCategory);
    renderTableHeaders(activeCategory);
    loadData();
});