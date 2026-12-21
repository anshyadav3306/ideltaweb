// Match the same class, board and stream combinations used by the server.
export function subjectCatalogue(options, schoolIds) {
    const same = (a, b) => String(a ?? '') === String(b ?? '');
    const school = (classId) => schoolIds.some((id) => same(id, classId));
    const key = (...parts) => parts.map((part) => String(part ?? '')).join(':');
    const boards = new Set(), streams = new Set(), streamContexts = new Set(), subjects = new Set();
    options.forEach((row) => {
        boards.add(key(row.class_level_id, row.board_id));
        if (row.stream_id != null) {
            streamContexts.add(key(row.class_level_id, row.board_id));
            streams.add(key(row.class_level_id, row.board_id, row.stream_id));
        }
        subjects.add(key(row.subject_id, row.class_level_id, row.board_id, row.stream_id));
    });
    return {
        school,
        boardAllowed: (classId, boardId) => boards.has(key(classId, boardId)),
        hasStreams: (classId, boardId) => streamContexts.has(key(classId, boardId)),
        streamAllowed: (classId, boardId, streamId) => streams.has(key(classId, boardId, streamId)),
        mentorClassAllowed: (classId, rows) => rows.some((row) => same(row.class_level_id, classId)),
        mentorBoardAllowed: (classId, boardId, rows) => rows.some((row) => same(row.class_level_id, classId) && same(row.board_id, boardId)),
        mentorStreamAllowed: (classId, boardId, streamId, rows) => rows.some((row) => same(row.class_level_id, classId) && same(row.board_id, boardId) && same(row.stream_id, streamId)),
        subjectAllowed: (subjectId, classId, boardId, streamId, rows) => {
            const board = school(classId) ? boardId : '';
            if (!rows) return subjects.has(key(subjectId, classId, board, '')) || subjects.has(key(subjectId, classId, board, streamId));
            return rows.some((row) => same(row.subject_id, subjectId) && same(row.class_level_id, classId) &&
                same(row.board_id, board) && (row.stream_id == null || same(row.stream_id, streamId)));
        },
    };
}
