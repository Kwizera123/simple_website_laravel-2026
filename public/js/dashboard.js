/* --- APPLICATION STATE MACHINE --- */
        let studentState = [
            { id: 101, name: "Alex Morgan", email: "alex@example.com", course: "Full-Stack Web Development" },
            { id: 102, name: "Sarah Jenkins", email: "sarah@example.com", course: "Advanced UI/UX Frameworks" },
            { id: 103, name: "Michael Chang", email: "michael@example.com", course: "Database Systems & Cloud" }
        ];

        let courseState = [
            { id: 1, title: "Full-Stack Web Development Mastery", description: "Comprehensive architectural path tracking frontend assets to relational server targets.", likes: 12, comments: ["Exceptional structural overview!", "Highly optimized coding workflow patterns."] },
            { id: 2, title: "Advanced UI/UX Responsive Engineering", description: "Fluid grid structures, reducing heavy rendering layout visual visual load structures.", likes: 8, comments: ["The layouts scale beautifully on mobile target viewports."] },
            { id: 3, title: "Database Architecture Systems", description: "Deep normalization engines handling transactional integrity and safe application queries.", likes: 4, comments: ["Clean implementation guidelines."] }
        ];

        /* --- SINGLE PAGE ROUTING ENGINE --- */
        document.querySelectorAll('.nav-item').forEach(navItem => {
            navItem.addEventListener('click', function() {
                document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
                document.querySelectorAll('.page-view').forEach(view => view.classList.remove('active-view'));
                
                this.classList.add('active');
                const viewTarget = this.getAttribute('data-target');
                document.getElementById(viewTarget).classList.add('active-view');
            });
        });

        /* --- STUDENTS CRUD MANAGEMENT SYSTEM --- */
        function renderStudentsTable() {
            const tableBody = document.getElementById('studentTableBody');
            tableBody.innerHTML = '';
            studentState.forEach(student => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${student.id}</td>
                    <td style="font-weight: 600;">${student.name}</td>
                    <td>${student.email}</td>
                    <td>${student.course}</td>
                    <td>
                        <button class="btn btn-primary btn-sm" onclick="editStudent(${student.id})">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteStudent(${student.id})">Delete</button>
                    </td>
                `;
                tableBody.appendChild(tr);
            });
            document.getElementById('stat-students').innerText = studentState.length;
        }

        function openStudentForm() {
            document.getElementById('studentFormContainer').style.display = 'block';
            document.getElementById('formTitle').innerText = "Add New Student Record";
            document.getElementById('studentId').value = '';
            document.getElementById('studentForm').reset();
        }

        function closeStudentForm() {
            document.getElementById('studentFormContainer').style.display = 'none';
        }

        function saveStudent(e) {
            e.preventDefault();
            const id = document.getElementById('studentId').value;
            const name = document.getElementById('studName').value;
            const email = document.getElementById('studEmail').value;
            const course = document.getElementById('studCourse').value;

            if (id) {
                // Update Target Operation
                studentState = studentState.map(s => s.id == id ? { id: parseInt(id), name, email, course } : s);
            } else {
                // Create Target Operation
                const generatedId = studentState.length > 0 ? Math.max(...studentState.map(s => s.id)) + 1 : 101;
                studentState.push({ id: generatedId, name, email, course });
            }

            renderStudentsTable();
            closeStudentForm();
        }

        function editStudent(id) {
            const target = studentState.find(s => s.id == id);
            if (!target) return;

            document.getElementById('studentFormContainer').style.display = 'block';
            document.getElementById('formTitle').innerText = "Modify Student Entry";
            document.getElementById('studentId').value = target.id;
            document.getElementById('studName').value = target.name;
            document.getElementById('studEmail').value = target.email;
            document.getElementById('studCourse').value = target.course;
        }

        function deleteStudent(id) {
            if (confirm("Confirm system erasure of student record?")) {
                studentState = studentState.filter(s => s.id != id);
                renderStudentsTable();
            }
        }

        /* --- COURSE ENGAGEMENT CONTROLLERS (LIKES & COMMENTS) --- */
        function renderCoursesGrid() {
            const grid = document.getElementById('coursesGrid');
            grid.innerHTML = '';

            courseState.forEach(course => {
                const card = document.createElement('div');
                card.className = 'course-card';
                
                let totalCommentsMarkup = '';
                course.comments.forEach(c => {
                    totalCommentsMarkup += `<li>${c}</li>`;
                });

                card.innerHTML = `
                    <div class="course-body">
                        <h3 class="course-title">${course.title}</h3>
                        <p style="color: var(--text-muted); font-size:14px; line-height:1.5;">${course.description}</p>
                        
                        <div class="course-actions">
                            <button class="like-btn" onclick="triggerLike(${course.id})">
                                ❤️ <span id="like-count-${course.id}">${course.likes}</span> Likes
                            </button>
                        </div>
                    </div>
                    <div class="comment-section">
                        <ul class="comment-list" id="comment-list-${course.id}">
                            ${totalCommentsMarkup}
                        </ul>
                        <div style="display: flex; gap: 5px;">
                            <input type="text" id="comment-input-${course.id}" placeholder="Type community comment..." style="padding:6px; font-size:13px; flex-grow:1;">
                            <button class="btn btn-primary btn-sm" onclick="submitComment(${course.id})">Post</button>
                        </div>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        function triggerLike(id) {
            const targetCourse = courseState.find(c => c.id === id);
            if (targetCourse) {
                targetCourse.likes++;
                document.getElementById(`like-count-${id}`).innerText = targetCourse.likes;
            }
        }

        function submitComment(id) {
            const inputField = document.getElementById(`comment-input-${id}`);
            const text = inputField.value.trim();
            if (!text) return;

            const targetCourse = courseState.find(c => c.id === id);
            if (targetCourse) {
                targetCourse.comments.push(text);
                
                const commentList = document.getElementById(`comment-list-${id}`);
                const li = document.createElement('li');
                li.innerText = text;
                commentList.appendChild(li);
                
                inputField.value = '';
            }
        }

        /* --- SYSTEM APP INITIALIZATION INITIALIZATION --- */
        window.onload = () => {
            renderStudentsTable();
            renderCoursesGrid();
        };