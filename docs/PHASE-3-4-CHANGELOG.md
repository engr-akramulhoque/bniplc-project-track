# BNI ProjectTrack — Phase 3 and Phase 4 integration notes

This Phase 4 package is based on the Phase 3 application and retains its project and category modules.

## Phase 3 compatibility adjustment

Category deletion now also checks for existing activities. A category cannot be deleted until its activities have been deleted, even if the category itself is inactive. This prevents cascading removal of child activity records without an explicit administrator action.

## Phase 4

See `PHASE-4.md` for activity management, allocation validation and progress calculation.
