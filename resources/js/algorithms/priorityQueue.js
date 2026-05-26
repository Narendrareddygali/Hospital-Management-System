/**
 * Priority Queue for patient triage.
 * Priority 1 = Life-Threatening (served first), 4 = Non-Urgent (served last).
 */
export class PriorityQueue {
    constructor() { this.items = []; }

    enqueue(patient, priority) {
        const el = { patient, priority };
        let added = false;
        for (let i = 0; i < this.items.length; i++) {
            if (el.priority < this.items[i].priority) {
                this.items.splice(i, 0, el);
                added = true;
                break;
            }
        }
        if (!added) this.items.push(el);
    }

    dequeue() { return this.items.shift(); }

    peek() { return this.items[0]; }

    isEmpty() { return this.items.length === 0; }

    size() { return this.items.length; }
}
