/**
 * Municipal SitRep edit page.
 * Each section container carries data-next-index (max existing index + 1),
 * so indexes are independent per section and never collide after deletions
 * or after a failed-validation re-render.
 */
(function () {
    'use strict';

    const CARD = 'padding:16px;margin:15px 0;';
    const REMOVE = (cls, label) =>
        `<button type="button" class="fi-button fi-button-secondary" onclick="this.closest('.${cls}').remove()">${label}</button>`;

    function appendRow(containerId, build) {
        const box = document.getElementById(containerId);
        if (!box) return;
        const i = parseInt(box.dataset.nextIndex || '0', 10);
        box.dataset.nextIndex = i + 1;
        box.insertAdjacentHTML('beforeend', build(i));
    }

    window.addFloodRow = function () {
        appendRow('flood-rows', (i) => `
            <div class="fi-card flood-row" style="${CARD}">
                <input type="hidden" name="floods[${i}][id]" value="">
                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field"><label>Barangay</label>
                        <input type="text" name="floods[${i}][barangay]" class="fi-input" maxlength="255" required></div>
                    <div class="sitrep-edit-field"><label>Depth of Flooding</label>
                        <input type="text" name="floods[${i}][depth]" class="fi-input" maxlength="255" required></div>
                    <div class="sitrep-edit-field full-width"><label>Remarks</label>
                        <textarea name="floods[${i}][remarks]" class="fi-input" rows="2"></textarea></div>
                </div>
                ${REMOVE('flood-row', 'Remove Entry')}
            </div>`);
    };

    window.addStationRow = function () {
        const lvl = (i, key, label, req) => `
            <div class="sitrep-edit-field"><label>${label}</label>
                <input type="number" name="stations[${i}][${key}]" class="fi-input" step="0.01" min="0" max="999.99" ${req ? 'required' : ''}></div>`;
        appendRow('station-rows', (i) => `
            <div class="fi-card station-row" style="${CARD}">
                <input type="hidden" name="stations[${i}][id]" value="">
                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field full-width"><label>Station Name</label>
                        <input type="text" name="stations[${i}][station]" class="fi-input" maxlength="255" required></div>
                    ${lvl(i, 'water_level', 'Water Level (m)', true)}
                    ${lvl(i, 'alert_level', 'Alert Level (m)', false)}
                    ${lvl(i, 'alarm_level', 'Alarm Level (m)', false)}
                    ${lvl(i, 'critical_level', 'Critical Level (m)', false)}
                </div>
                ${REMOVE('station-row', 'Remove Station')}
            </div>`);
    };

    window.addLifelineRow = function () {
        appendRow('lifeline-rows', (i) => `
            <div class="fi-card lifeline-row" style="${CARD}">
                <input type="hidden" name="lifelines[${i}][id]" value="">
                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field"><label>Category</label>
                        <select name="lifelines[${i}][category]" class="fi-input" required>
                            <option value="">Select Category</option>
                            <option value="road">Roads and Bridges</option>
                            <option value="power">Power Interruption</option>
                            <option value="comms">Communications</option>
                            <option value="water">Water Supply</option>
                        </select></div>
                    <div class="sitrep-edit-field"><label>Name / Location</label>
                        <input type="text" name="lifelines[${i}][name]" class="fi-input" maxlength="255"></div>
                    <div class="sitrep-edit-field"><label>Status</label>
                        <input type="text" name="lifelines[${i}][status]" class="fi-input" maxlength="255" required></div>
                    <div class="sitrep-edit-field"><label>Interruption Date and Time</label>
                        <input type="datetime-local" name="lifelines[${i}][interrupted_at]" class="fi-input"></div>
                    <div class="sitrep-edit-field"><label>Restoration Date and Time</label>
                        <input type="datetime-local" name="lifelines[${i}][restored_at]" class="fi-input"></div>
                    <div class="sitrep-edit-field full-width"><label>Remarks</label>
                        <textarea name="lifelines[${i}][remarks]" class="fi-input" rows="2"></textarea></div>
                </div>
                ${REMOVE('lifeline-row', 'Remove Entry')}
            </div>`);
    };

    window.addEvacuationRow = function () {
        const num = (i, key, label) => `
            <div class="sitrep-edit-field"><label>${label}</label>
                <input type="number" name="evacuations[${i}][${key}]" class="fi-input" min="0"></div>`;
        appendRow('evacuation-rows', (i) => `
            <div class="fi-card evacuation-row" style="${CARD}">
                <input type="hidden" name="evacuations[${i}][id]" value="">
                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field"><label>Barangay</label>
                        <input type="text" name="evacuations[${i}][barangay]" class="fi-input" maxlength="255"></div>
                    ${num(i, 'no_barangays', 'Number of Barangays')}
                    ${num(i, 'families', 'Families Evacuated')}
                    ${num(i, 'persons', 'Persons Evacuated')}
                    ${num(i, 'centers', 'Number of Evacuation Centers')}
                    <div class="sitrep-edit-field"><label>Evacuation Date</label>
                        <input type="date" name="evacuations[${i}][evacuation_date]" class="fi-input"></div>
                    <div class="sitrep-edit-field full-width"><label>Remarks</label>
                        <textarea name="evacuations[${i}][remarks]" class="fi-input" rows="3"></textarea></div>
                </div>
                ${REMOVE('evacuation-row', 'Remove Evacuation Entry')}
            </div>`);
    };

    window.addPopulationRow = function () {
        const fields = {
            barangay: 'Barangay',
            centers: 'Evacuation Centers',
            inside_families: 'Families Inside Evacuation Centers',
            inside_persons: 'Persons Inside Evacuation Centers',
            outside_families: 'Families Outside Evacuation Centers',
            outside_persons: 'Persons Outside Evacuation Centers',
            households: 'Total Households',
            affected_families: 'Affected Families',
            affected_individuals: 'Affected Individuals',
            children_count: 'Children',
            senior_citizens_count: 'Senior Citizens',
            pwd_count: 'Persons with Disabilities',
            bedridden_count: 'Bedridden Persons',
        };
        appendRow('population-rows', (i) => {
            let inputs = '';
            for (const [key, label] of Object.entries(fields)) {
                const isText = key === 'barangay';
                inputs += `
                    <div class="sitrep-edit-field"><label>${label}</label>
                        <input type="${isText ? 'text' : 'number'}" name="populations[${i}][${key}]" class="fi-input"
                            ${isText ? 'maxlength="255" required' : 'min="0"'}></div>`;
            }
            return `
            <div class="fi-card population-row" style="${CARD}">
                <input type="hidden" name="populations[${i}][id]" value="">
                <div class="sitrep-edit-grid">${inputs}
                    <div class="sitrep-edit-field full-width"><label>Remarks</label>
                        <textarea name="populations[${i}][remarks]" class="fi-input" rows="2"></textarea></div>
                </div>
                ${REMOVE('population-row', 'Remove Entry')}
            </div>`;
        });
    };

    window.addCasualtyRow = function () {
        appendRow('casualty-rows', (i) => `
            <div class="fi-card casualty-row" style="${CARD}">
                <input type="hidden" name="casualties[${i}][id]" value="">
                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field"><label>Barangay</label>
                        <input type="text" name="casualties[${i}][barangay]" class="fi-input"></div>
                    <div class="sitrep-edit-field"><label>Name</label>
                        <input type="text" name="casualties[${i}][name]" class="fi-input" required></div>
                    <div class="sitrep-edit-field"><label>Gender</label>
                        <input type="text" name="casualties[${i}][gender]" class="fi-input"></div>
                    <div class="sitrep-edit-field"><label>Age</label>
                        <input type="number" min="0" max="150" name="casualties[${i}][age]" class="fi-input"></div>
                    <div class="sitrep-edit-field"><label>Address</label>
                        <input type="text" name="casualties[${i}][address]" class="fi-input"></div>
                    <div class="sitrep-edit-field"><label>Cause / Date / Remarks</label>
                        <textarea name="casualties[${i}][cause_date_remark]" class="fi-input" rows="2"></textarea></div>
                </div>
                ${REMOVE('casualty-row', 'Remove Entry')}
            </div>`);
    };

    window.addHouseRow = function () {
        appendRow('house-rows', (i) => `
            <div class="fi-card house-row" style="${CARD}">
                <input type="hidden" name="houses[${i}][id]" value="">
                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field"><label>Barangay</label>
                        <input name="houses[${i}][barangay]" class="fi-input" required></div>
                    <div class="sitrep-edit-field"><label>Partially Damaged</label>
                        <input type="number" min="0" name="houses[${i}][partially_damaged]" class="fi-input"></div>
                    <div class="sitrep-edit-field"><label>Totally Damaged</label>
                        <input type="number" min="0" name="houses[${i}][totally_damaged]" class="fi-input"></div>
                </div>
                ${REMOVE('house-row', 'Remove Entry')}
            </div>`);
    };

    window.addDamageRow = function () {
        appendRow('damage-rows', (i) => `
            <div class="fi-card damage-row" style="${CARD}">
                <input type="hidden" name="damage_costs[${i}][id]" value="">
                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field"><label>Damage Category</label>
                        <input name="damage_costs[${i}][category]" class="fi-input" required></div>
                    <div class="sitrep-edit-field"><label>Estimated Amount (₱)</label>
                        <input type="number" min="0" step="0.01" name="damage_costs[${i}][amount]" class="fi-input" required></div>
                    <div class="sitrep-edit-field full-width"><label>Remarks</label>
                        <textarea name="damage_costs[${i}][remarks]" class="fi-input"></textarea></div>
                </div>
                ${REMOVE('damage-row', 'Remove Entry')}
            </div>`);
    };

    window.addIncidentRow = function () {
        appendRow('incident-rows', (i) => `
            <div class="fi-card incident-row" style="${CARD}">
                <input type="hidden" name="incidents[${i}][id]" value="">
                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field"><label>Incident</label>
                        <input name="incidents[${i}][incident]" class="fi-input" required></div>
                    <div class="sitrep-edit-field"><label>Status</label>
                        <input name="incidents[${i}][status]" class="fi-input"></div>
                    <div class="sitrep-edit-field full-width"><label>Remarks</label>
                        <textarea name="incidents[${i}][remarks]" class="fi-input"></textarea></div>
                </div>
                ${REMOVE('incident-row', 'Remove Entry')}
            </div>`);
    };

    window.addAssistanceRow = function () {
        appendRow('assistance-rows', (i) => `
            <div class="fi-card assistance-row" style="${CARD}">
                <input type="hidden" name="assistances[${i}][id]" value="">
                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field"><label>Agency</label>
                        <input name="assistances[${i}][agency]" class="fi-input" required></div>
                    <div class="sitrep-edit-field"><label>Kind of Assistance</label>
                        <input name="assistances[${i}][kind_of_assistance]" class="fi-input" required></div>
                    <div class="sitrep-edit-field full-width"><label>Remarks</label>
                        <textarea name="assistances[${i}][remarks]" class="fi-input"></textarea></div>
                </div>
                ${REMOVE('assistance-row', 'Remove Entry')}
            </div>`);
    };

    window.addActionRow = function () {
        appendRow('action-rows', (i) => `
            <div class="fi-card action-row" style="${CARD}">
                <input type="hidden" name="actions[${i}][id]" value="">
                <div class="sitrep-edit-grid">
                    <div class="sitrep-edit-field full-width"><label>Action / Response Taken</label>
                        <textarea name="actions[${i}][description]" class="fi-input" rows="3" required></textarea></div>
                    <div class="sitrep-edit-field"><label>Display Order</label>
                        <input type="number" min="0" name="actions[${i}][sort_order]" class="fi-input" value="${i}"></div>
                </div>
                ${REMOVE('action-row', 'Remove Entry')}
            </div>`);
    };
})();
