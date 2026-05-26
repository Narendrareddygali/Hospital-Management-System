/**
 * Dijkstra's Algorithm — finds shortest path from startNode to all others.
 * Used for emergency hospital routing. Distances represent travel time in minutes.
 */
export function findShortestPath(graph, startNode) {
    const distances = {};
    const prev = {};
    const pq = new MinPriorityQueue();

    for (const node in graph) {
        distances[node] = node === startNode ? 0 : Infinity;
        prev[node] = null;
        pq.enqueue(node, distances[node]);
    }

    while (!pq.isEmpty()) {
        const { node: minNode } = pq.dequeue();

        for (const neighbor in graph[minNode] || {}) {
            const weight = graph[minNode][neighbor];
            const alt = distances[minNode] + weight;
            if (alt < distances[neighbor]) {
                distances[neighbor] = alt;
                prev[neighbor] = minNode;
                pq.updatePriority(neighbor, alt);
            }
        }
    }

    return { distances, prev };
}

class MinPriorityQueue {
    constructor() { this.nodes = []; }

    enqueue(node, priority) {
        this.nodes.push({ node, priority });
        this._sort();
    }

    dequeue() { return this.nodes.shift(); }

    updatePriority(node, priority) {
        const idx = this.nodes.findIndex(n => n.node === node);
        if (idx !== -1) { this.nodes[idx].priority = priority; this._sort(); }
    }

    isEmpty() { return this.nodes.length === 0; }

    _sort() { this.nodes.sort((a, b) => a.priority - b.priority); }
}
