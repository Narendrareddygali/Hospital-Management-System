/**
 * Dijkstra's Algorithm to find the shortest path from a starting node to all other nodes.
 * Used for finding the nearest available hospital.
 */
export function findShortestPath(graph, startNode) {
  let distances = {};
  let prev = {};
  let pq = new PriorityQueueForDijkstra();

  // Initialize distances
  for (let node in graph) {
    if (node === startNode) {
      distances[node] = 0;
      pq.enqueue(node, 0);
    } else {
      distances[node] = Infinity;
      pq.enqueue(node, Infinity);
    }
    prev[node] = null;
  }

  while (!pq.isEmpty()) {
    let { node: minNode } = pq.dequeue();

    for (let neighbor in graph[minNode]) {
      let weight = graph[minNode][neighbor];
      let alt = distances[minNode] + weight;

      if (alt < distances[neighbor]) {
        distances[neighbor] = alt;
        prev[neighbor] = minNode;
        pq.updatePriority(neighbor, alt);
      }
    }
  }

  return { distances, prev };
}

// Simple internal PQ for Dijkstra to avoid circular dependencies
class PriorityQueueForDijkstra {
  constructor() {
    this.nodes = [];
  }

  enqueue(node, priority) {
    this.nodes.push({ node, priority });
    this.sort();
  }

  dequeue() {
    return this.nodes.shift();
  }

  updatePriority(node, priority) {
    let index = this.nodes.findIndex((n) => n.node === node);
    if (index !== -1) {
      this.nodes[index].priority = priority;
      this.sort();
    }
  }

  isEmpty() {
    return this.nodes.length === 0;
  }

  sort() {
    this.nodes.sort((a, b) => a.priority - b.priority);
  }
}
