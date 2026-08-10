// Societies data loader and modal generator
class SocietiesManager {
    constructor() {
        this.societiesData = null;
    }

    async loadSocietiesData() {
        try {
            const response = await fetch('societies-data.json');
            this.societiesData = await response.json();
            return this.societiesData;
        } catch (error) {
            console.error('Error loading societies data:', error);
            return null;
        }
    }

    generateSocietyCard(society, isHomePage = false) {
        const cardClass = isHomePage ? 'society-card-home' : 'society-card';
        const iconClass = isHomePage ? 'society-card-icon-home' : 'society-card-icon';
        const titleClass = isHomePage ? 'society-card-title-home' : 'society-card-title';
        const descClass = isHomePage ? 'society-card-description-home' : 'society-card-description';
        const linkClass = isHomePage ? 'society-card-link-home' : 'society-card-link';

        return `
            <div class="${cardClass}" onclick="openModal('${society.id}')">
                <div class="${iconClass}">
                    ${isHomePage ?
                        `<img src="${society.image}" alt="${society.title}">` :
                        `<i class="${society.icon}"></i>`
                    }
                </div>
                <div class="society-card-content${isHomePage ? '-home' : ''}">
                    <h3 class="${titleClass}">${society.title}</h3>
                    <p class="${descClass}">${society.description}</p>
                    <a href="javascript:void(0)" class="${linkClass}" onclick="openModal('${society.id}'); event.stopPropagation();">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        `;
    }

    generateSocietyModal(society) {
        let modalContent = '';

        society.sections.forEach(section => {
            switch(section.type) {
                case 'text':
                    modalContent += `
                        <div class="modal-section${society.id.includes('Home') ? '-home' : ''}">
                            <h3 class="modal-section-title${society.id.includes('Home') ? '-home' : ''}">${section.title}</h3>
                            <p class="modal-text${society.id.includes('Home') ? '-home' : ''}">${section.content}</p>
                        </div>
                    `;
                    break;

                case 'highlight':
                    modalContent += `
                        <div class="modal-section${society.id.includes('Home') ? '-home' : ''}">
                            <h3 class="modal-section-title${society.id.includes('Home') ? '-home' : ''}">${section.title}</h3>
                            <div class="highlight-box${society.id.includes('Home') ? '-home' : ''}">
                                <p class="modal-text${society.id.includes('Home') ? '-home' : ''}">${section.content}</p>
                            </div>
                        </div>
                    `;
                    break;

                case 'list':
                    modalContent += `
                        <div class="modal-section${society.id.includes('Home') ? '-home' : ''}">
                            <h3 class="modal-section-title${society.id.includes('Home') ? '-home' : ''}">${section.title}</h3>
                            <ol class="modal-list${society.id.includes('Home') ? '-home' : ''}">
                                ${section.items.map(item => `
                                    <li>
                                        <strong>${item.title}</strong>
                                        <p>${item.description}</p>
                                    </li>
                                `).join('')}
                            </ol>
                        </div>
                    `;
                    break;

                case 'executive':
                    modalContent += `
                        <div class="modal-section${society.id.includes('Home') ? '-home' : ''}">
                            <h3 class="modal-section-title${society.id.includes('Home') ? '-home' : ''}">${section.title}</h3>
                            <ol class="modal-list${society.id.includes('Home') ? '-home' : ''}">
                                ${section.members.map(member => `
                                    <li><strong>${member.role}:</strong> ${member.name}</li>
                                `).join('')}
                            </ol>
                        </div>
                    `;
                    break;
            }
        });

        return `
            <div id="${society.id}" class="content-modal${society.id.includes('Home') ? '-home' : ''}">
                <div class="modal-content${society.id.includes('Home') ? '-home' : ''}">
                    <div class="modal-header${society.id.includes('Home') ? '-home' : ''}">
                        <h2 class="modal-title${society.id.includes('Home') ? '-home' : ''}">${society.title}</h2>
                        <button class="modal-close${society.id.includes('Home') ? '-home' : ''}" onclick="closeModal('${society.id}')">&times;</button>
                    </div>
                    <div class="modal-body${society.id.includes('Home') ? '-home' : ''}">
                        <div class="modal-image-container${society.id.includes('Home') ? '-home' : ''}">
                            <img src="${society.image}" alt="${society.title}" class="modal-image${society.id.includes('Home') ? '-home' : ''}">
                        </div>
                        ${modalContent}
                    </div>
                </div>
            </div>
        `;
    }

    renderSocietiesGrid(containerId, isHomePage = false) {
        if (!this.societiesData) return;

        const container = document.getElementById(containerId);
        if (!container) return;

        let gridHTML = '';
        this.societiesData.societies.forEach(society => {
            gridHTML += this.generateSocietyCard(society, isHomePage);
        });

        container.innerHTML = gridHTML;
    }

    renderSocietiesModals(containerId, isHomePage = false) {
        if (!this.societiesData) return;

        const container = document.getElementById(containerId);
        if (!container) return;

        let modalsHTML = '';
        this.societiesData.societies.forEach(society => {
            modalsHTML += this.generateSocietyModal(society);
        });

        container.innerHTML = modalsHTML;
    }
}

// Global instance
const societiesManager = new SocietiesManager();

// Modal functions
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}