// COMPONENTS, UTILS& EXTERNAL LIBs
import Layout from "../../components/layouts/Layout";
import Location from "../../components/layouts/Locations/Location";

const Home = () => {
  return (
    <Layout title={" Locations "} description={"Locations Page"}>
      <main>
        <Location />
      </main>
    </Layout>
  );
};

export default Home;
