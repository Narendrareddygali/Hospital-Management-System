/**
 * A simple Priority Queue implementation for patient triage.
 * Patients with higher priority (lower priority values) are served first.
 */
export class PriorityQueue {
  constructor() {
    this.items = [];
  }

  // Priority levels: 1 (Critical), 2 (Urgent), 3 (Standard), 4 (Non-Urgent)
  enqueue(patient, priority) {
    const queueElement = { patient, priority };
    let added = false;
    for (let i = 0; i < this.items.length; i++) {
      if (queueElement.priority < this.items[i].priority) {
        this.items.splice(i, 0, queueElement);
        added = true;
        break;
      }
    }
    if (!added) {
      this.items.push(queueElement);
    }
  }

  dequeue() {
    return this.items.shift();
  }

  isEmpty() {
    return this.items.length === 0;
  }

  peek() {
    return this.items[0];
  }
}
