import type { PostedOnMeta } from '../forum/components/PostedOn';

declare module 'flarum/common/models/Post' {
  export default interface Post {
    postedOn: () => string | null | undefined;
    postedOnMeta: () => PostedOnMeta | null | undefined;
  }
}

declare module 'flarum/common/models/User' {
  export default interface User {
    disclosePostedOn: () => boolean | undefined;
  }
}

declare module 'flarum/forum/components/SettingsPage' {
  export default interface SettingsPage {
    disclosePostedOnLoading?: boolean;
  }
}
